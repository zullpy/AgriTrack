/**
 * AgriTrack Offline Store & Sync Manager
 * Using browser IndexedDB for offline-first data persistence.
 */

const DB_NAME = 'AgriTrackDB';
const DB_VERSION = 4;

class AgriOfflineStore {
    constructor() {
        this.db = null;
        this.isSyncing = false;
    }

    _isLocalOfflineId(id, legacyPrefix) {
        const s = String(id ?? '');
        return s.startsWith(legacyPrefix)
            || s.startsWith('uuid_')
            || /^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i.test(s);
    }

    _removeQueuedLocalMutations(queueStore, localId, types = []) {
        const target = String(localId ?? '');
        if (!target) return;
        const req = queueStore.openCursor();
        req.onsuccess = (e) => {
            const cursor = e.target.result;
            if (!cursor) return;
            const val = cursor.value || {};
            const typeMatches = types.length === 0 || types.includes(val.type);
            const data = val.data || {};
            if (typeMatches && (
                String(val.local_id ?? '') === target ||
                String(val.uuid ?? '') === target ||
                String(data.id ?? '') === target ||
                String(data.raw_id ?? '') === target ||
                String(data.step_id ?? '') === target ||
                String(data.activity_id ?? '') === target
            )) {
                cursor.delete();
            }
            cursor.continue();
        };
    }

    async init() {
        if (this.db) return this.db;

        return new Promise((resolve, reject) => {
            const request = indexedDB.open(DB_NAME, DB_VERSION);

            request.onupgradeneeded = (e) => {
                const db = e.target.result;

                // Object store for medicines cache
                if (!db.objectStoreNames.contains('medicines')) {
                    const medicineStore = db.createObjectStore('medicines', { keyPath: 'client_id' });
                    medicineStore.createIndex('id', 'id', { unique: false });
                    medicineStore.createIndex('is_synced', 'is_synced', { unique: false });
                }

                // Object store for crop activities cache & drafts
                if (!db.objectStoreNames.contains('crop_activities')) {
                    const actStore = db.createObjectStore('crop_activities', { keyPath: 'client_id' });
                    actStore.createIndex('crop_id', 'crop_id', { unique: false });
                    actStore.createIndex('is_synced', 'is_synced', { unique: false });
                }

                // Object store for keuangan transactions
                if (!db.objectStoreNames.contains('keuangan_transactions')) {
                    const trxStore = db.createObjectStore('keuangan_transactions', { keyPath: 'client_id' });
                    trxStore.createIndex('raw_id', 'raw_id', { unique: false });
                    trxStore.createIndex('is_synced', 'is_synced', { unique: false });
                }

                // Object store for keuangan categories
                if (!db.objectStoreNames.contains('keuangan_categories')) {
                    db.createObjectStore('keuangan_categories', { keyPath: 'client_id' });
                }

                // Object store for sync queue (mutations made while offline)
                if (!db.objectStoreNames.contains('sync_queue')) {
                    db.createObjectStore('sync_queue', { keyPath: 'queue_id', autoIncrement: true });
                }

                // Object store for land preparation steps
                if (!db.objectStoreNames.contains('land_preparation_steps')) {
                    const landStore = db.createObjectStore('land_preparation_steps', { keyPath: 'client_id' });
                    landStore.createIndex('id', 'id', { unique: false });
                    landStore.createIndex('is_synced', 'is_synced', { unique: false });
                }

                // Object store for planting seeds
                if (!db.objectStoreNames.contains('planting_seeds')) {
                    const seedStore = db.createObjectStore('planting_seeds', { keyPath: 'client_id' });
                    seedStore.createIndex('id', 'id', { unique: false });
                    seedStore.createIndex('is_synced', 'is_synced', { unique: false });
                }

                // Object store for planting steps
                if (!db.objectStoreNames.contains('planting_steps')) {
                    const plantStepStore = db.createObjectStore('planting_steps', { keyPath: 'client_id' });
                    plantStepStore.createIndex('id', 'id', { unique: false });
                    plantStepStore.createIndex('planting_seed_id', 'planting_seed_id', { unique: false });
                    plantStepStore.createIndex('is_synced', 'is_synced', { unique: false });
                }
            };

            request.onsuccess = (e) => {
                this.db = e.target.result;
                resolve(this.db);
            };

            request.onerror = (e) => {
                console.error('IndexedDB open error:', e);
                reject(e);
            };
        });
    }

    async getTransaction(storeName, mode = 'readonly') {
        await this.init();
        return this.db.transaction(storeName, mode);
    }

    /**
     * Cache a list of medicines from server into local IndexedDB
     */
    async cacheServerMedicines(medicines) {
        const tx = await this.getTransaction(['medicines', 'sync_queue'], 'readwrite');
        const medStore = tx.objectStore('medicines');
        const queueStore = tx.objectStore('sync_queue');

        // Check if we have pending local creations to preserve
        const pendingQueueReq = queueStore.getAll();

        return new Promise((resolve) => {
            pendingQueueReq.onsuccess = () => {
                const pending = pendingQueueReq.result || [];
                const localIds = new Set(
                    pending.filter(q => q.action === 'create' && (!q.type || q.type === 'medicine')).map(q => q.local_id)
                );

                // Clear synced medicines and rewrite with fresh server data
                const clearReq = medStore.openCursor();
                clearReq.onsuccess = (e) => {
                    const cursor = e.target.result;
                    if (cursor) {
                        if (!localIds.has(cursor.value.client_id)) {
                            cursor.delete();
                        }
                        cursor.continue();
                    } else {
                        // Put new medicines
                        medicines.forEach((m) => {
                            medStore.put({
                                ...m,
                                client_id: 'srv_' + m.id,
                                is_synced: true
                            });
                        });
                        resolve(true);
                    }
                };
            };
        });
    }

    /**
     * Get all medicines (both synced and offline pending)
     */
    async getAllMedicines() {
        const tx = await this.getTransaction('medicines', 'readonly');
        const store = tx.objectStore('medicines');
        return new Promise((resolve) => {
            const req = store.getAll();
            req.onsuccess = () => {
                // Sort latest first
                const list = (req.result || []).sort((a, b) => {
                    return (b.id || 0) - (a.id || 0);
                });
                resolve(list);
            };
            req.onerror = () => resolve([]);
        });
    }

    /**
     * Add a new medicine while offline
     */
    async addMedicineOffline(data) {
        const tx = await this.getTransaction(['medicines', 'sync_queue'], 'readwrite');
        const medStore = tx.objectStore('medicines');
        const queueStore = tx.objectStore('sync_queue');

        const uuid = (typeof window.AgriFormHelper !== 'undefined' && window.AgriFormHelper.generateUUID)
            ? window.AgriFormHelper.generateUUID()
            : ('uuid_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8));
        const localId = uuid;

        const record = {
            ...data,
            id: null,
            server_id: null,
            uuid: uuid,
            client_id: localId,
            is_synced: false,
            sync_status: 'pending',
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString()
        };

        medStore.put(record);
        queueStore.add({
            uuid: uuid,
            type: 'medicine',
            action: 'create',
            local_id: localId,
            data: data,
            sync_status: 'pending',
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    /**
     * Update medicine while offline
     */
    async updateMedicineOffline(id, data) {
        const tx = await this.getTransaction(['medicines', 'sync_queue'], 'readwrite');
        const medStore = tx.objectStore('medicines');
        const queueStore = tx.objectStore('sync_queue');

        const req = medStore.get('srv_' + id);
        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { id: id, client_id: 'srv_' + id };
                const updated = { ...current, ...data, is_synced: false };
                medStore.put(updated);
                queueStore.add({
                    type: 'medicine',
                    action: 'update',
                    data: { id, ...data },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    /**
     * Delete medicine while offline
     */
    async deleteMedicineOffline(id, clientId) {
        const tx = await this.getTransaction(['medicines', 'sync_queue'], 'readwrite');
        const medStore = tx.objectStore('medicines');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = !id || this._isLocalOfflineId(id, 'offline_') || this._isLocalOfflineId(clientId, 'offline_');
        const targetKey = clientId || (isLocal ? String(id) : ('srv_' + id));
        if (targetKey) {
            medStore.delete(targetKey);
        }

        if (isLocal) {
            this._removeQueuedLocalMutations(queueStore, clientId || id, ['medicine']);
        } else if (id) {
            queueStore.add({
                type: 'medicine',
                action: 'delete',
                data: { id: Number(id) || id },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    /**
     * Add a crop activity while offline in Kalender HST
     */
    async addCropActivityOffline(cropId, data) {
        const tx = await this.getTransaction(['crop_activities', 'sync_queue'], 'readwrite');
        const actStore = tx.objectStore('crop_activities');
        const queueStore = tx.objectStore('sync_queue');

        const uuid = (typeof window.AgriFormHelper !== 'undefined' && window.AgriFormHelper.generateUUID)
            ? window.AgriFormHelper.generateUUID()
            : ('uuid_act_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8));
        const localId = uuid;

        const record = {
            ...data,
            id: null,
            server_id: null,
            uuid: uuid,
            crop_id: parseInt(cropId, 10),
            client_id: localId,
            is_synced: false,
            sync_status: 'pending',
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString()
        };

        actStore.put(record);
        queueStore.add({
            uuid: uuid,
            type: 'crop_activity',
            action: 'create',
            local_id: localId,
            crop_id: parseInt(cropId, 10),
            data: data,
            sync_status: 'pending',
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    /**
     * Get offline draft activities / overrides for a specific crop
     */
    async getOfflineCropActivities(cropId) {
        try {
            const tx = await this.getTransaction('crop_activities', 'readonly');
            const store = tx.objectStore('crop_activities');
            return new Promise((resolve) => {
                const req = store.getAll();
                req.onsuccess = () => {
                    const list = (req.result || []).filter(item => item.crop_id === parseInt(cropId, 10));
                    resolve(list);
                };
                req.onerror = () => resolve([]);
            });
        } catch (e) {
            return [];
        }
    }

    /**
     * Update a crop activity (either local draft or server record) while offline
     */
    async updateCropActivityOffline(cropId, idOrClientId, data) {
        const tx = await this.getTransaction(['crop_activities', 'sync_queue'], 'readwrite');
        const actStore = tx.objectStore('crop_activities');
        const queueStore = tx.objectStore('sync_queue');

        const parsedCropId = parseInt(cropId, 10);
        const isLocal = this._isLocalOfflineId(idOrClientId, 'offline_');
        const targetKey = String(idOrClientId);

        if (isLocal) {
            const getReq = actStore.get(targetKey);
            getReq.onsuccess = () => {
                const current = getReq.result || { client_id: targetKey, crop_id: parsedCropId };
                const updated = {
                    ...current,
                    ...data,
                    client_id: targetKey,
                    crop_id: parsedCropId,
                    is_synced: false,
                    updated_at: new Date().toISOString()
                };
                actStore.put(updated);

                const qReq = queueStore.openCursor();
                let updatedQueue = false;
                qReq.onsuccess = (e) => {
                    const cursor = e.target.result;
                    if (!cursor) {
                        if (!updatedQueue) {
                            queueStore.add({
                                type: 'crop_activity',
                                action: 'update',
                                crop_id: parsedCropId,
                                data: { id: targetKey, ...data },
                                timestamp: Date.now()
                            });
                        }
                        return;
                    }
                    const val = cursor.value || {};
                    if ((val.type === 'crop_activity' || val.type === 'kalender_hst') &&
                        (val.action === 'create' || val.action === 'create_activity') &&
                        (String(val.local_id ?? '') === targetKey || String(val.uuid ?? '') === targetKey)) {
                        val.data = { ...(val.data || {}), ...data };
                        cursor.update(val);
                        updatedQueue = true;
                        return;
                    }
                    cursor.continue();
                };
            };
        } else {
            const numId = Number(idOrClientId);
            const editKey = 'edit_act_' + numId;
            const getReq = actStore.get(editKey);
            getReq.onsuccess = () => {
                const prev = getReq.result || {};
                const mergedPhotos = [
                    ...(Array.isArray(prev.photos_base64) ? prev.photos_base64 : []),
                    ...(Array.isArray(data.photos_base64) ? data.photos_base64 : [])
                ];
                actStore.put({
                    ...prev,
                    ...data,
                    ...(mergedPhotos.length > 0 ? { photos_base64: mergedPhotos } : {}),
                    client_id: editKey,
                    id: numId,
                    crop_id: parsedCropId,
                    _edited: true,
                    updated_at: new Date().toISOString()
                });
            };
            queueStore.add({
                type: 'crop_activity',
                action: 'update',
                crop_id: parsedCropId,
                data: { id: numId, ...data },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    /**
     * Toggle activity completion status while offline
     */
    async toggleCropActivityOffline(cropId, idOrClientId, newStatus) {
        const tx = await this.getTransaction(['crop_activities', 'sync_queue'], 'readwrite');
        const actStore = tx.objectStore('crop_activities');
        const queueStore = tx.objectStore('sync_queue');

        const parsedCropId = parseInt(cropId, 10);
        const isLocal = this._isLocalOfflineId(idOrClientId, 'offline_');
        const targetKey = String(idOrClientId);

        if (isLocal) {
            const getReq = actStore.get(targetKey);
            getReq.onsuccess = () => {
                const current = getReq.result || { client_id: targetKey, crop_id: parsedCropId };
                actStore.put({ ...current, status: newStatus, updated_at: new Date().toISOString() });
            };
            const qReq = queueStore.openCursor();
            let updatedQueue = false;
            qReq.onsuccess = (e) => {
                const cursor = e.target.result;
                if (!cursor) {
                    if (!updatedQueue) {
                        queueStore.add({
                            type: 'crop_activity',
                            action: 'toggle_status',
                            crop_id: parsedCropId,
                            data: { id: targetKey, status: newStatus },
                            timestamp: Date.now()
                        });
                    }
                    return;
                }
                const val = cursor.value || {};
                if ((val.type === 'crop_activity' || val.type === 'kalender_hst') &&
                    (val.action === 'create' || val.action === 'create_activity') &&
                    (String(val.local_id ?? '') === targetKey || String(val.uuid ?? '') === targetKey)) {
                    val.data = { ...(val.data || {}), status: newStatus };
                    cursor.update(val);
                    updatedQueue = true;
                    return;
                }
                cursor.continue();
            };
        } else {
            const numId = Number(idOrClientId);
            actStore.put({
                client_id: 'toggle_act_' + numId,
                id: numId,
                crop_id: parsedCropId,
                _toggled: true,
                status: newStatus,
                updated_at: new Date().toISOString()
            });
            queueStore.add({
                type: 'crop_activity',
                action: 'toggle_status',
                crop_id: parsedCropId,
                data: { id: numId, status: newStatus },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    /**
     * Delete an existing photo from an activity while offline
     */
    async deleteCropActivityPhotoOffline(cropId, activityId, targetUrl) {
        const tx = await this.getTransaction(['crop_activities', 'sync_queue'], 'readwrite');
        const actStore = tx.objectStore('crop_activities');
        const queueStore = tx.objectStore('sync_queue');

        const parsedCropId = parseInt(cropId, 10);
        const numId = Number(activityId);

        actStore.put({
            client_id: 'del_photo_' + numId + '_' + Date.now() + '_' + Math.random().toString(36).slice(2, 6),
            id: numId,
            crop_id: parsedCropId,
            _deletedPhoto: true,
            target: targetUrl
        });

        queueStore.add({
            type: 'crop_activity',
            action: 'delete_photo',
            crop_id: parsedCropId,
            data: { activity_id: numId, target: targetUrl },
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    /**
     * Delete an offline crop activity draft or queue deletion for a server activity
     */
    async deleteCropActivityOffline(activityId, clientId, cropId = null) {
        const tx = await this.getTransaction(['crop_activities', 'sync_queue'], 'readwrite');
        const actStore = tx.objectStore('crop_activities');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = !activityId || this._isLocalOfflineId(activityId, 'offline_') || this._isLocalOfflineId(clientId, 'offline_');
        const targetLocalKey = clientId || (isLocal ? String(activityId) : null);

        if (targetLocalKey) {
            actStore.delete(targetLocalKey);
        }

        if (isLocal) {
            this._removeQueuedLocalMutations(queueStore, targetLocalKey || activityId, ['crop_activity', 'kalender_hst']);
        } else if (activityId) {
            const numId = Number(activityId);
            const parsedCropId = cropId ? parseInt(cropId, 10) : null;
            actStore.delete('edit_act_' + numId);
            actStore.delete('toggle_act_' + numId);
            actStore.put({
                client_id: 'del_act_' + numId,
                id: numId,
                crop_id: parsedCropId,
                _deleted: true
            });
            this._removeQueuedLocalMutations(queueStore, numId, ['crop_activity', 'kalender_hst']);
            queueStore.add({
                type: 'crop_activity',
                action: 'delete',
                crop_id: parsedCropId,
                data: { id: numId },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    /**
     * Get pending sync items count
     */
    async getPendingCount() {
        const tx = await this.getTransaction('sync_queue', 'readonly');
        const store = tx.objectStore('sync_queue');
        return new Promise((resolve) => {
            const req = store.count();
            req.onsuccess = () => resolve(req.result || 0);
            req.onerror = () => resolve(0);
        });
    }

    /**
     * Synchronize pending offline mutations to the Laravel server
     */
    async syncAll() {
        if (!navigator.onLine || this.isSyncing) {
            return { synced: false, reason: 'offline_or_busy' };
        }

        this.isSyncing = true;
        window.dispatchEvent(new CustomEvent('agri:sync-status', { detail: { status: 'syncing' } }));

        try {
            const tx = await this.getTransaction('sync_queue', 'readonly');
            const store = tx.objectStore('sync_queue');
            const queueReq = store.getAll();

            const mutations = await new Promise((resolve) => {
                queueReq.onsuccess = () => resolve(queueReq.result || []);
                queueReq.onerror = () => resolve([]);
            });

            if (mutations.length === 0) {
                const path = window.location.pathname || '';
                const needsMedicines = ['/data-obat', '/stok-obat', '/kalender-hst', '/kalender-hss', '/dashboard', '/tanaman-aktif']
                    .some((prefix) => path.startsWith(prefix));
                const lastMedSync = Number(sessionStorage.getItem('agri_med_sync_ts') || 0);
                const isStale = (Date.now() - lastMedSync) > 60000;

                if (needsMedicines && isStale) {
                    const res = await fetch('/api/medicines');
                    if (res.ok) {
                        const json = await res.json();
                        if (json.success && json.data) {
                            await this.cacheServerMedicines(json.data);
                            sessionStorage.setItem('agri_med_sync_ts', String(Date.now()));
                        }
                    }
                }

                let dexieCount = 0;
                if (window.AgriSyncManager && typeof window.AgriSyncManager.syncPending === 'function') {
                    const dRes = await window.AgriSyncManager.syncPending();
                    dexieCount = dRes?.count || 0;
                }
                const remainingPending = (await this.getPendingCount())
                    + (window.AgriSyncManager ? await window.AgriSyncManager.getPendingCount() : 0);

                this.isSyncing = false;
                window.dispatchEvent(new CustomEvent('agri:sync-status', {
                    detail: { status: remainingPending > 0 ? 'syncing' : 'online', pending: remainingPending }
                }));
                if (dexieCount > 0) {
                    window.dispatchEvent(new CustomEvent('agri:sync-success', { detail: { count: dexieCount } }));
                }
                return { synced: true, count: dexieCount };
            }

            // Group mutations by type
            const medicineMutations = mutations.filter(m => !m.type || m.type === 'medicine');
            const hstMutations = mutations.filter(m => m.type === 'crop_activity' || m.type === 'kalender_hst');
            const keuanganMutations = mutations.filter(m => m.type === 'keuangan');
            const landMutations = mutations.filter(m => m.type === 'land_step');
            const plantingMutations = mutations.filter(m => m.type === 'planting_step' || m.type === 'planting_seed');

            let totalProcessed = 0;
            const syncedQueueIds = [];

            // Sync medicines if any
            if (medicineMutations.length > 0) {
                const medRes = await fetch('/api/medicines/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ mutations: medicineMutations })
                });

                if (medRes.ok) {
                    const medResult = await medRes.json();
                    if (medResult.success) {
                        totalProcessed += (medResult.processed_count || medicineMutations.length);
                        medicineMutations.forEach(m => syncedQueueIds.push(m.queue_id));
                        if (medResult.medicines) {
                            await this.cacheServerMedicines(medResult.medicines);
                        }
                    }
                }
            }

            // Sync Kalender HST activities if any
            if (hstMutations.length > 0) {
                const hstRes = await fetch('/api/kalender-hst/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ mutations: hstMutations })
                });

                if (hstRes.ok) {
                    const hstResult = await hstRes.json();
                    if (hstResult.success) {
                        totalProcessed += (hstResult.processed_count || hstMutations.length);
                        hstMutations.forEach(m => syncedQueueIds.push(m.queue_id));
                        // Clear draft crop_activities store
                        const actTx = await this.getTransaction('crop_activities', 'readwrite');
                        actTx.objectStore('crop_activities').clear();
                        await new Promise((r) => { actTx.oncomplete = r; });
                    }
                }
            }

            // Sync Keuangan transactions & categories if any
            if (keuanganMutations.length > 0) {
                const kRes = await fetch('/api/keuangan/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ mutations: keuanganMutations })
                });

                if (kRes.ok) {
                    const kResult = await kRes.json();
                    if (kResult.success) {
                        totalProcessed += (kResult.processed_count || keuanganMutations.length);
                        keuanganMutations.forEach(m => syncedQueueIds.push(m.queue_id));
                        const kSnap = await fetch('/api/keuangan');
                        if (kSnap.ok) {
                            const kJson = await kSnap.json();
                            if (kJson.success) {
                                await this.cacheKeuanganData(kJson.transactions, kJson.categories);
                            }
                        }
                    }
                }
            }

            // Sync Pengolahan Tanah (Land Preparation Steps) if any
            if (landMutations.length > 0) {
                const lRes = await fetch('/api/steps/pengolahan-tanah/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ mutations: landMutations })
                });

                if (lRes.ok) {
                    const lResult = await lRes.json();
                    if (lResult.success) {
                        totalProcessed += (lResult.processed_count || landMutations.length);
                        landMutations.forEach(m => syncedQueueIds.push(m.queue_id));
                        if (lResult.steps) {
                            await this.cacheLandPreparationSteps(lResult.steps);
                        }
                    }
                }
            }

            // Sync Penanaman Bibit (Planting Seeds & Steps) if any
            if (plantingMutations.length > 0) {
                const pRes = await fetch('/api/steps/penanaman-bibit/sync', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ mutations: plantingMutations })
                });

                if (pRes.ok) {
                    const pResult = await pRes.json();
                    if (pResult.success) {
                        totalProcessed += (pResult.processed_count || plantingMutations.length);
                        plantingMutations.forEach(m => syncedQueueIds.push(m.queue_id));
                        if (pResult.seeds) {
                            await this.cachePlantingData(pResult.seeds);
                        }
                    }
                }
            }

            // Delete ONLY queue items whose group succeeded
            if (syncedQueueIds.length > 0) {
                const clearTx = await this.getTransaction('sync_queue', 'readwrite');
                const clearStore = clearTx.objectStore('sync_queue');
                syncedQueueIds.forEach((qid) => {
                    if (qid !== undefined && qid !== null) {
                        clearStore.delete(qid);
                    }
                });
                await new Promise((r) => { clearTx.oncomplete = r; });
            }

            if (window.AgriSyncManager && typeof window.AgriSyncManager.syncPending === 'function') {
                const dRes = await window.AgriSyncManager.syncPending();
                totalProcessed += (dRes?.count || 0);
            }

            const remainingPending = (await this.getPendingCount())
                + (window.AgriSyncManager ? await window.AgriSyncManager.getPendingCount() : 0);

            this.isSyncing = false;
            window.dispatchEvent(new CustomEvent('agri:sync-status', {
                detail: { status: remainingPending > 0 ? 'syncing' : 'online', pending: remainingPending }
            }));
            if (totalProcessed > 0) {
                window.dispatchEvent(new CustomEvent('agri:sync-success', {
                    detail: { count: totalProcessed }
                }));
            }

            return { synced: remainingPending === 0, count: totalProcessed, pending: remainingPending };
        } catch (err) {
            console.warn('Sync failed, will retry later:', err);
            this.isSyncing = false;
            window.dispatchEvent(new CustomEvent('agri:sync-status', { detail: { status: 'error', error: err.message } }));
            return { synced: false, error: err.message };
        }
    }

    /**
     * Cache Keuangan data snapshot in IndexedDB
     */
    async cacheKeuanganData(transactions = [], categories = []) {
        try {
            const tx = await this.getTransaction(['keuangan_transactions', 'keuangan_categories', 'sync_queue'], 'readwrite');
            const trxStore = tx.objectStore('keuangan_transactions');
            const catStore = tx.objectStore('keuangan_categories');
            const queueStore = tx.objectStore('sync_queue');

            const pendingQueueReq = queueStore.getAll();
            return new Promise((resolve) => {
                pendingQueueReq.onsuccess = () => {
                    const pending = pendingQueueReq.result || [];
                    const pendingTrxLocalIds = new Set(
                        pending.filter(q => q.type === 'keuangan' && q.action === 'create_transaction').map(q => q.local_id)
                    );
                    const pendingCatLocalIds = new Set(
                        pending.filter(q => q.type === 'keuangan' && q.action === 'create_category').map(q => q.local_id)
                    );

                    // Clear synced transactions & put fresh
                    const clearTrxReq = trxStore.openCursor();
                    clearTrxReq.onsuccess = (e) => {
                        const cursor = e.target.result;
                        if (cursor) {
                            if (!pendingTrxLocalIds.has(cursor.value.client_id)) {
                                cursor.delete();
                            }
                            cursor.continue();
                        } else {
                            transactions.forEach((t) => {
                                trxStore.put({
                                    ...t,
                                    client_id: 'srv_' + (t.raw_id || t.id),
                                    is_synced: true
                                });
                            });
                        }
                    };

                    // Clear synced categories & put fresh
                    const clearCatReq = catStore.openCursor();
                    clearCatReq.onsuccess = (e) => {
                        const cursor = e.target.result;
                        if (cursor) {
                            if (!pendingCatLocalIds.has(cursor.value.client_id)) {
                                cursor.delete();
                            }
                            cursor.continue();
                        } else {
                            categories.forEach((c) => {
                                catStore.put({
                                    ...c,
                                    client_id: 'srv_' + c.id,
                                    is_synced: true
                                });
                            });
                            resolve(true);
                        }
                    };
                };
                pendingQueueReq.onerror = () => resolve(false);
            });
        } catch (e) {
            console.warn('cacheKeuanganData error:', e);
            return false;
        }
    }

    /**
     * Read Keuangan data from offline IndexedDB
     */
    async getOfflineKeuanganData(periode = 'semua') {
        try {
            const tx = await this.getTransaction(['keuangan_transactions', 'keuangan_categories'], 'readonly');
            const trxStore = tx.objectStore('keuangan_transactions');
            const catStore = tx.objectStore('keuangan_categories');

            const allTrx = await new Promise((res) => {
                const req = trxStore.getAll();
                req.onsuccess = () => res(req.result || []);
                req.onerror = () => res([]);
            });

            const allCats = await new Promise((res) => {
                const req = catStore.getAll();
                req.onsuccess = () => res(req.result || []);
                req.onerror = () => res([]);
            });

            const now = new Date();
            const currentYear = now.getFullYear();
            const currentMonth = now.getMonth();

            const filteredTrx = allTrx.filter(item => {
                if (periode === 'semua') return true;
                if (!item.tanggal && !item.tanggal_raw) return true;
                const d = new Date(item.tanggal_raw || item.tanggal);
                if (isNaN(d.getTime())) return true;

                if (periode === 'tahun_ini') {
                    return d.getFullYear() === currentYear;
                }
                if (periode === 'bulan_ini') {
                    return d.getFullYear() === currentYear && d.getMonth() === currentMonth;
                }
                return true;
            }).sort((a, b) => {
                const da = new Date(a.tanggal_raw || a.tanggal || 0);
                const db = new Date(b.tanggal_raw || b.tanggal || 0);
                return db - da;
            });

            let totalPemasukan = 0;
            let totalPengeluaran = 0;
            let jumlahPemasukan = 0;
            let jumlahPengeluaran = 0;

            filteredTrx.forEach(t => {
                const nom = parseFloat(t.nominal) || 0;
                if (t.tipe === 'pemasukan') {
                    totalPemasukan += nom;
                    jumlahPemasukan++;
                } else {
                    totalPengeluaran += nom;
                    jumlahPengeluaran++;
                }
            });

            const saldoBersih = totalPemasukan - totalPengeluaran;
            const formatRupiah = (num) => 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

            return {
                success: true,
                is_offline: true,
                periode: periode,
                totalPemasukan: totalPemasukan,
                formatted_total_pemasukan: formatRupiah(totalPemasukan),
                totalPengeluaran: totalPengeluaran,
                formatted_total_pengeluaran: formatRupiah(totalPengeluaran),
                saldoBersih: saldoBersih,
                formatted_saldo_bersih: formatRupiah(saldoBersih),
                transaksiList: filteredTrx,
                totalTransaksi: filteredTrx.length,
                jumlahPemasukan: jumlahPemasukan,
                jumlahPengeluaran: jumlahPengeluaran,
                categories: allCats
            };
        } catch (e) {
            console.error('getOfflineKeuanganData error:', e);
            return null;
        }
    }

    async _ensureOfflineCategoryHierarchy(catStore, queueStore, kategori, subKategori, tipe) {
        if (!kategori || !kategori.trim()) return;
        const allCatsReq = catStore.getAll();
        return new Promise((resolve) => {
            allCatsReq.onsuccess = () => {
                const cats = allCatsReq.result || [];
                const katTrimmed = kategori.trim();
                let rootCat = cats.find(c => (!c.parent_id || c.parent_id === null) && c.nama && c.nama.toLowerCase().trim() === katTrimmed.toLowerCase());

                if (!rootCat) {
                    const localId = 'offline_cat_' + Date.now();
                    rootCat = {
                        id: localId,
                        client_id: localId,
                        nama: katTrimmed,
                        tipe: tipe || 'pengeluaran',
                        parent_id: null,
                        subcategories: [],
                        is_synced: false
                    };
                    catStore.put(rootCat);
                    if (queueStore) {
                        queueStore.add({
                            type: 'keuangan',
                            action: 'create_category',
                            local_id: localId,
                            data: { nama: rootCat.nama, tipe: rootCat.tipe, parent_id: null },
                            timestamp: Date.now()
                        });
                    }
                }

                if (subKategori && subKategori.trim()) {
                    const subTrimmed = subKategori.trim();
                    if (!Array.isArray(rootCat.subcategories)) {
                        rootCat.subcategories = [];
                    }
                    const exists = rootCat.subcategories.some(s => s.nama && s.nama.toLowerCase().trim() === subTrimmed.toLowerCase());
                    if (!exists) {
                        const subLocalId = 'offline_cat_' + Date.now() + '_' + Math.random().toString(36).substr(2, 4);
                        const subObj = {
                            id: subLocalId,
                            client_id: subLocalId,
                            nama: subTrimmed,
                            tipe: rootCat.tipe || tipe || 'pengeluaran',
                            parent_id: rootCat.id,
                            subcategories: [],
                            is_synced: false
                        };
                        rootCat.subcategories.push(subObj);
                        catStore.put(rootCat);
                        if (queueStore) {
                            queueStore.add({
                                type: 'keuangan',
                                action: 'create_category',
                                local_id: subLocalId,
                                data: { nama: subTrimmed, tipe: subObj.tipe, parent_id: rootCat.id },
                                timestamp: Date.now()
                            });
                        }
                    }
                }

                resolve(rootCat);
            };
            allCatsReq.onerror = () => resolve(null);
        });
    }

    async addKeuanganTransactionOffline(data) {
        const tx = await this.getTransaction(['keuangan_transactions', 'keuangan_categories', 'sync_queue'], 'readwrite');
        const trxStore = tx.objectStore('keuangan_transactions');
        const catStore = tx.objectStore('keuangan_categories');
        const queueStore = tx.objectStore('sync_queue');

        await this._ensureOfflineCategoryHierarchy(catStore, queueStore, data.kategori, data.sub_kategori, data.tipe);

        const uuid = (typeof window.AgriFormHelper !== 'undefined' && window.AgriFormHelper.generateUUID)
            ? window.AgriFormHelper.generateUUID()
            : ('uuid_trx_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8));
        const localId = uuid;
        const nominal = parseInt((data.nominal || '0').toString().replace(/[^0-9]/g, ''), 10) || 0;
        const formatRupiah = (num) => 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

        const record = {
            id: localId,
            raw_id: null,
            server_id: null,
            uuid: uuid,
            client_id: localId,
            source: 'manual',
            tipe: data.tipe || 'pengeluaran',
            kategori: data.kategori || 'Lainnya',
            sub_kategori: data.sub_kategori || null,
            kategori_label: data.sub_kategori ? `${data.kategori} › ${data.sub_kategori}` : (data.kategori || 'Lainnya'),
            judul: data.judul || 'Transaksi Offline',
            nominal: nominal,
            formatted_nominal: formatRupiah(nominal),
            tanggal: data.tanggal || new Date().toISOString().split('T')[0],
            tanggal_raw: data.tanggal || new Date().toISOString().split('T')[0],
            formatted_tanggal: data.tanggal || 'Hari ini',
            crop_id: data.crop_id || null,
            keterangan: data.keterangan || null,
            deskripsi: data.keterangan || 'Offline (Belum Sinkron)',
            nota_url: data.foto_nota_base64 || data.foto_base64 || null,
            is_synced: false,
            is_offline: true,
            sync_status: 'pending',
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString()
        };

        trxStore.put(record);
        queueStore.add({
            uuid: uuid,
            type: 'keuangan',
            action: 'create_transaction',
            local_id: localId,
            data: data,
            sync_status: 'pending',
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    async updateKeuanganTransactionOffline(id, data) {
        const tx = await this.getTransaction(['keuangan_transactions', 'keuangan_categories', 'sync_queue'], 'readwrite');
        const trxStore = tx.objectStore('keuangan_transactions');
        const catStore = tx.objectStore('keuangan_categories');
        const queueStore = tx.objectStore('sync_queue');

        if (data.kategori) {
            await this._ensureOfflineCategoryHierarchy(catStore, queueStore, data.kategori, data.sub_kategori, data.tipe);
        }

        const isLocal = this._isLocalOfflineId(id, 'offline_trx_');
        const targetKey = isLocal ? String(id) : ('srv_' + id);
        const req = trxStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: id };
                const nominal = data.nominal ? parseInt(data.nominal.toString().replace(/[^0-9]/g, ''), 10) : current.nominal;
                const formatRupiah = (num) => 'Rp ' + Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');

                const updated = {
                    ...current,
                    ...data,
                    nominal: nominal,
                    formatted_nominal: formatRupiah(nominal),
                    is_synced: false
                };
                trxStore.put(updated);
                queueStore.add({
                    type: 'keuangan',
                    action: 'update_transaction',
                    data: { raw_id: isLocal ? targetKey : (current.raw_id || id), ...data },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async deleteKeuanganTransactionOffline(id) {
        const tx = await this.getTransaction(['keuangan_transactions', 'sync_queue'], 'readwrite');
        const trxStore = tx.objectStore('keuangan_transactions');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(id, 'offline_trx_');
        const targetKey = isLocal ? String(id) : ('srv_' + id);
        trxStore.delete(targetKey);

        if (isLocal) {
            this._removeQueuedLocalMutations(queueStore, targetKey, ['keuangan']);
        } else {
            queueStore.add({
                type: 'keuangan',
                action: 'delete_transaction',
                data: { raw_id: id },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async addKeuanganCategoryOffline(data) {
        const tx = await this.getTransaction(['keuangan_categories', 'sync_queue'], 'readwrite');
        const catStore = tx.objectStore('keuangan_categories');
        const queueStore = tx.objectStore('sync_queue');

        const localId = 'offline_cat_' + Date.now();
        const record = {
            id: localId,
            client_id: localId,
            nama: data.nama,
            tipe: data.tipe,
            parent_id: data.parent_id || null,
            subcategories: [],
            is_synced: false
        };

        catStore.put(record);
        queueStore.add({
            type: 'keuangan',
            action: 'create_category',
            local_id: localId,
            data: data,
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    async deleteKeuanganCategoryOffline(id) {
        const tx = await this.getTransaction(['keuangan_categories', 'sync_queue'], 'readwrite');
        const catStore = tx.objectStore('keuangan_categories');
        const queueStore = tx.objectStore('sync_queue');

        const targetKey = String(id).startsWith('offline_cat_') ? id : ('srv_' + id);
        catStore.delete(targetKey);

        if (!String(id).startsWith('offline_cat_')) {
            queueStore.add({
                type: 'keuangan',
                action: 'delete_category',
                data: { id: id },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    // ══════════════════════════════════════════════════════════════════
    // PENGOLAHAN TANAH (LAND PREPARATION STEPS) OFFLINE METHODS
    // ══════════════════════════════════════════════════════════════════

    async cacheLandPreparationSteps(steps = []) {
        const tx = await this.getTransaction(['land_preparation_steps', 'sync_queue'], 'readwrite');
        const landStore = tx.objectStore('land_preparation_steps');
        const queueStore = tx.objectStore('sync_queue');

        const pendingQueueReq = queueStore.getAll();
        return new Promise((resolve) => {
            pendingQueueReq.onsuccess = () => {
                const pending = pendingQueueReq.result || [];
                const localIds = new Set(
                    pending.filter(q => q.type === 'land_step' && q.action === 'create').map(q => q.local_id)
                );

                const clearReq = landStore.openCursor();
                clearReq.onsuccess = (e) => {
                    const cursor = e.target.result;
                    if (cursor) {
                        if (!localIds.has(cursor.value.client_id) && !this._isLocalOfflineId(cursor.value.client_id, 'offline_land_')) {
                            cursor.delete();
                        }
                        cursor.continue();
                    } else {
                        steps.forEach((step) => {
                            landStore.put({
                                ...step,
                                client_id: 'srv_' + step.id,
                                is_synced: true
                            });
                        });
                        resolve(true);
                    }
                };
            };
        });
    }

    async getAllLandPreparationSteps() {
        const tx = await this.getTransaction('land_preparation_steps', 'readonly');
        const store = tx.objectStore('land_preparation_steps');
        return new Promise((resolve) => {
            const req = store.getAll();
            req.onsuccess = () => {
                const results = req.result || [];
                results.sort((a, b) => {
                    const urutanA = typeof a.urutan === 'number' ? a.urutan : 999;
                    const urutanB = typeof b.urutan === 'number' ? b.urutan : 999;
                    if (urutanA !== urutanB) return urutanA - urutanB;
                    return String(a.nomor || '').localeCompare(String(b.nomor || ''), undefined, { numeric: true });
                });
                resolve(results);
            };
            req.onerror = () => resolve([]);
        });
    }

    async addLandPreparationStepOffline(data) {
        const tx = await this.getTransaction(['land_preparation_steps', 'sync_queue'], 'readwrite');
        const landStore = tx.objectStore('land_preparation_steps');
        const queueStore = tx.objectStore('sync_queue');

        const uuid = (typeof window.AgriFormHelper !== 'undefined' && window.AgriFormHelper.generateUUID)
            ? window.AgriFormHelper.generateUUID()
            : ('uuid_land_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8));
        const localId = uuid;
        const rawNomor = (data.nomor || '1').toString().trim();
        const numPart = parseInt(rawNomor.replace(/[^0-9]/g, ''), 10);
        const urutan = !isNaN(numPart) && numPart > 0 ? numPart : 999;

        const photosBase64 = data.photos_base64 || [];
        const photoItems = photosBase64.map(b64 => ({
            url: b64,
            public_id: null,
            storage_type: 'offline_base64'
        }));

        const record = {
            id: localId,
            server_id: null,
            uuid: uuid,
            client_id: localId,
            nomor: rawNomor,
            urutan: urutan,
            judul: data.judul || 'Langkah Baru',
            waktu: data.waktu || null,
            deskripsi: data.deskripsi || '-',
            tips: data.tips || null,
            spesifikasi: null,
            foto: photoItems,
            foto_urls: photosBase64,
            foto_count: photosBase64.length,
            is_synced: false,
            sync_status: 'pending',
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString()
        };

        landStore.put(record);
        queueStore.add({
            uuid: uuid,
            type: 'land_step',
            action: 'create',
            local_id: localId,
            data: data,
            sync_status: 'pending',
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    async updateLandPreparationStepOffline(id, data) {
        const tx = await this.getTransaction(['land_preparation_steps', 'sync_queue'], 'readwrite');
        const landStore = tx.objectStore('land_preparation_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(id, 'offline_land_');
        const targetKey = isLocal ? String(id) : ('srv_' + id);
        const req = landStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: id };
                let existingPhotos = Array.isArray(current.foto) ? current.foto : [];

                if (Array.isArray(data.deleted_photos) && data.deleted_photos.length > 0) {
                    const toDelete = new Set(data.deleted_photos);
                    existingPhotos = existingPhotos.filter(p => {
                        const url = (p && typeof p === 'object') ? (p.url || p.public_id) : p;
                        return !toDelete.has(url);
                    });
                }

                const newBase64 = data.photos_base64 || [];
                const newPhotoItems = newBase64.map(b64 => ({
                    url: b64,
                    public_id: null,
                    storage_type: 'offline_base64'
                }));

                const allPhotos = [...existingPhotos, ...newPhotoItems];
                const allUrls = allPhotos.map(p => (p && typeof p === 'object') ? (p.url || '') : String(p));

                const rawNomor = (data.nomor || current.nomor || '1').toString().trim();
                const numPart = parseInt(rawNomor.replace(/[^0-9]/g, ''), 10);
                const urutan = !isNaN(numPart) && numPart > 0 ? numPart : (current.urutan || 999);

                const updated = {
                    ...current,
                    ...data,
                    nomor: rawNomor,
                    urutan: urutan,
                    foto: allPhotos,
                    foto_urls: allUrls,
                    foto_count: allPhotos.length,
                    is_synced: false
                };

                landStore.put(updated);
                queueStore.add({
                    type: 'land_step',
                    action: 'update',
                    data: { id: current.id || id, ...data },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async deleteLandPreparationStepOffline(id) {
        const tx = await this.getTransaction(['land_preparation_steps', 'sync_queue'], 'readwrite');
        const landStore = tx.objectStore('land_preparation_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(id, 'offline_land_');
        const targetKey = isLocal ? String(id) : ('srv_' + id);
        landStore.delete(targetKey);

        if (isLocal) {
            this._removeQueuedLocalMutations(queueStore, targetKey, ['land_step']);
        } else {
            queueStore.add({
                type: 'land_step',
                action: 'delete',
                data: { id: id },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async uploadLandPreparationPhotosOffline(stepId, photosBase64) {
        const tx = await this.getTransaction(['land_preparation_steps', 'sync_queue'], 'readwrite');
        const landStore = tx.objectStore('land_preparation_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(stepId, 'offline_land_');
        const targetKey = isLocal ? String(stepId) : ('srv_' + stepId);
        const req = landStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: stepId };
                const existingPhotos = Array.isArray(current.foto) ? current.foto : [];
                const newItems = (photosBase64 || []).map(b64 => ({
                    url: b64,
                    public_id: null,
                    storage_type: 'offline_base64'
                }));
                const allPhotos = [...existingPhotos, ...newItems];
                const allUrls = allPhotos.map(p => (p && typeof p === 'object') ? (p.url || '') : String(p));

                const updated = {
                    ...current,
                    foto: allPhotos,
                    foto_urls: allUrls,
                    foto_count: allPhotos.length,
                    is_synced: false
                };
                landStore.put(updated);

                queueStore.add({
                    type: 'land_step',
                    action: 'upload_photos',
                    data: { step_id: current.id || stepId, photos_base64: photosBase64 },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async deleteLandPreparationPhotoOffline(stepId, photoUrl) {
        const tx = await this.getTransaction(['land_preparation_steps', 'sync_queue'], 'readwrite');
        const landStore = tx.objectStore('land_preparation_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(stepId, 'offline_land_');
        const targetKey = isLocal ? String(stepId) : ('srv_' + stepId);
        const req = landStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: stepId };
                const existingPhotos = Array.isArray(current.foto) ? current.foto : [];
                const remaining = existingPhotos.filter(p => {
                    const u = (p && typeof p === 'object') ? (p.url || p.public_id) : p;
                    return u !== photoUrl;
                });
                const allUrls = remaining.map(p => (p && typeof p === 'object') ? (p.url || '') : String(p));

                const updated = {
                    ...current,
                    foto: remaining,
                    foto_urls: allUrls,
                    foto_count: remaining.length,
                    is_synced: false
                };
                landStore.put(updated);

                if (!isLocal) {
                    queueStore.add({
                        type: 'land_step',
                        action: 'delete_photo',
                        data: { step_id: stepId, photo_url: photoUrl },
                        timestamp: Date.now()
                    });
                }
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    // ══════════════════════════════════════════════════════════════════
    // PENANAMAN BIBIT (SEEDS & PLANTING STEPS) OFFLINE METHODS
    // ══════════════════════════════════════════════════════════════════

    async cachePlantingData(seeds = []) {
        const tx = await this.getTransaction(['planting_seeds', 'planting_steps', 'sync_queue'], 'readwrite');
        const seedStore = tx.objectStore('planting_seeds');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const pendingQueueReq = queueStore.getAll();
        return new Promise((resolve) => {
            pendingQueueReq.onsuccess = () => {
                const pending = pendingQueueReq.result || [];
                const pendingSeedLocalIds = new Set(
                    pending.filter(q => q.type === 'planting_seed' && q.action === 'create_seed').map(q => q.local_id)
                );
                const pendingStepLocalIds = new Set(
                    pending.filter(q => q.type === 'planting_step' && q.action === 'create_step').map(q => q.local_id)
                );

                // Clean synced seeds
                const clearSeedReq = seedStore.openCursor();
                clearSeedReq.onsuccess = (e) => {
                    const cursor = e.target.result;
                    if (cursor) {
                        if (!pendingSeedLocalIds.has(cursor.value.client_id) && !this._isLocalOfflineId(cursor.value.client_id, 'offline_seed_')) {
                            cursor.delete();
                        }
                        cursor.continue();
                    } else {
                        // Clean synced steps
                        const clearStepReq = stepStore.openCursor();
                        clearStepReq.onsuccess = (e2) => {
                            const cursor2 = e2.target.result;
                            if (cursor2) {
                                if (!pendingStepLocalIds.has(cursor2.value.client_id) && !this._isLocalOfflineId(cursor2.value.client_id, 'offline_pstep_')) {
                                    cursor2.delete();
                                }
                                cursor2.continue();
                            } else {
                                // Put fresh seeds & their steps
                                seeds.forEach(seed => {
                                    seedStore.put({
                                        id: seed.id,
                                        client_id: 'srv_' + seed.id,
                                        nama_bibit: seed.nama_bibit,
                                        varietas: seed.varietas,
                                        deskripsi: seed.deskripsi,
                                        urutan: seed.urutan,
                                        is_synced: true
                                    });

                                    const steps = seed.steps || [];
                                    steps.forEach(st => {
                                        stepStore.put({
                                            ...st,
                                            client_id: 'srv_' + st.id,
                                            planting_seed_id: seed.id,
                                            is_synced: true
                                        });
                                    });
                                });
                                resolve(true);
                            }
                        };
                    }
                };
            };
        });
    }

    async putServerSeed(seed) {
        if (!seed) return;
        const tx = await this.getTransaction(['planting_seeds'], 'readwrite');
        const seedStore = tx.objectStore('planting_seeds');
        return new Promise((resolve) => {
            const client_id = 'srv_' + seed.id;
            seedStore.put({
                id: seed.id,
                client_id: client_id,
                nama_bibit: seed.nama_bibit,
                varietas: seed.varietas,
                deskripsi: seed.deskripsi,
                urutan: seed.urutan,
                is_synced: true
            });
            tx.oncomplete = () => resolve(true);
            tx.onerror = () => resolve(false);
        });
    }

    async putServerPlantingStep(step) {
        if (!step) return;
        const tx = await this.getTransaction(['planting_steps'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        return new Promise((resolve) => {
            const client_id = 'srv_' + step.id;
            stepStore.put({
                ...step,
                client_id: client_id,
                planting_seed_id: step.planting_seed_id,
                is_synced: true
            });
            tx.oncomplete = () => resolve(true);
            tx.onerror = () => resolve(false);
        });
    }

    async removeServerSeed(seedId) {
        const tx = await this.getTransaction(['planting_seeds', 'planting_steps'], 'readwrite');
        const seedStore = tx.objectStore('planting_seeds');
        const stepStore = tx.objectStore('planting_steps');
        return new Promise((resolve) => {
            seedStore.delete('srv_' + seedId);
            seedStore.delete(seedId);
            const req = stepStore.openCursor();
            req.onsuccess = (e) => {
                const cursor = e.target.result;
                if (cursor) {
                    if (String(cursor.value.planting_seed_id) === String(seedId)) {
                        cursor.delete();
                    }
                    cursor.continue();
                } else {
                    resolve(true);
                }
            };
            req.onerror = () => resolve(false);
        });
    }

    async removeServerPlantingStep(stepId) {
        const tx = await this.getTransaction(['planting_steps'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        return new Promise((resolve) => {
            stepStore.delete('srv_' + stepId);
            stepStore.delete(stepId);
            tx.oncomplete = () => resolve(true);
            tx.onerror = () => resolve(false);
        });
    }

    async getAllPlantingSeedsWithSteps() {
        const tx = await this.getTransaction(['planting_seeds', 'planting_steps'], 'readonly');
        const seedStore = tx.objectStore('planting_seeds');
        const stepStore = tx.objectStore('planting_steps');

        const [seeds, steps] = await Promise.all([
            new Promise((res) => {
                const req = seedStore.getAll();
                req.onsuccess = () => res(req.result || []);
                req.onerror = () => res([]);
            }),
            new Promise((res) => {
                const req = stepStore.getAll();
                req.onsuccess = () => res(req.result || []);
                req.onerror = () => res([]);
            })
        ]);

        // Group steps by seed
        const stepsBySeed = {};
        steps.forEach(st => {
            const sid = String(st.planting_seed_id);
            if (!stepsBySeed[sid]) stepsBySeed[sid] = [];
            stepsBySeed[sid].push(st);
        });

        // Sort steps for each seed
        Object.keys(stepsBySeed).forEach(sid => {
            stepsBySeed[sid].sort((a, b) => {
                const urutanA = typeof a.urutan === 'number' ? a.urutan : 999;
                const urutanB = typeof b.urutan === 'number' ? b.urutan : 999;
                if (urutanA !== urutanB) return urutanA - urutanB;
                return String(a.nomor || '').localeCompare(String(b.nomor || ''), undefined, { numeric: true });
            });
        });

        // Attach steps to seed objects
        const results = seeds.map(seed => {
            const seedKey = String(seed.id);
            const rawKey = String(seed.client_id).replace(/^srv_/, '');
            const seedSteps = stepsBySeed[seedKey] || stepsBySeed[rawKey] || [];
            return {
                ...seed,
                steps: seedSteps
            };
        });

        // Sort seeds
        results.sort((a, b) => {
            const urutanA = typeof a.urutan === 'number' ? a.urutan : 999;
            const urutanB = typeof b.urutan === 'number' ? b.urutan : 999;
            if (urutanA !== urutanB) return urutanA - urutanB;
            return String(a.nama_bibit || '').localeCompare(String(b.nama_bibit || ''));
        });

        return results;
    }

    async addPlantingSeedOffline(data) {
        const tx = await this.getTransaction(['planting_seeds', 'sync_queue'], 'readwrite');
        const seedStore = tx.objectStore('planting_seeds');
        const queueStore = tx.objectStore('sync_queue');

        const uuid = (typeof window.AgriFormHelper !== 'undefined' && window.AgriFormHelper.generateUUID)
            ? window.AgriFormHelper.generateUUID()
            : ('uuid_seed_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8));
        const localId = uuid;
        const record = {
            id: localId,
            server_id: null,
            uuid: uuid,
            client_id: localId,
            nama_bibit: data.nama_bibit || 'Bibit Baru',
            varietas: data.varietas || '',
            deskripsi: data.deskripsi || '',
            urutan: 999,
            steps: [],
            is_synced: false,
            sync_status: 'pending',
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString()
        };

        seedStore.put(record);
        queueStore.add({
            uuid: uuid,
            type: 'planting_seed',
            action: 'create_seed',
            local_id: localId,
            data: data,
            sync_status: 'pending',
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    async updatePlantingSeedOffline(id, data) {
        const tx = await this.getTransaction(['planting_seeds', 'sync_queue'], 'readwrite');
        const seedStore = tx.objectStore('planting_seeds');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(id, 'offline_seed_');
        const targetKey = isLocal ? String(id) : ('srv_' + id);
        const req = seedStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: id };
                const updated = {
                    ...current,
                    ...data,
                    is_synced: false
                };
                seedStore.put(updated);
                queueStore.add({
                    type: 'planting_seed',
                    action: 'update_seed',
                    data: { id: current.id || id, ...data },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async deletePlantingSeedOffline(id) {
        const tx = await this.getTransaction(['planting_seeds', 'planting_steps', 'sync_queue'], 'readwrite');
        const seedStore = tx.objectStore('planting_seeds');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(id, 'offline_seed_');
        const targetKey = isLocal ? String(id) : ('srv_' + id);
        seedStore.delete(targetKey);

        // Delete associated steps
        const stepCursorReq = stepStore.openCursor();
        stepCursorReq.onsuccess = (e) => {
            const cursor = e.target.result;
            if (cursor) {
                if (String(cursor.value.planting_seed_id) === String(id) || String(cursor.value.planting_seed_id) === String(targetKey)) {
                    if (isLocal && cursor.value.client_id) {
                        this._removeQueuedLocalMutations(queueStore, cursor.value.client_id, ['planting_step']);
                    }
                    cursor.delete();
                }
                cursor.continue();
            }
        };

        if (isLocal) {
            this._removeQueuedLocalMutations(queueStore, targetKey, ['planting_seed']);
        } else {
            queueStore.add({
                type: 'planting_seed',
                action: 'delete_seed',
                data: { id: id },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async addPlantingStepOffline(seedId, data) {
        const tx = await this.getTransaction(['planting_steps', 'sync_queue'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const uuid = (typeof window.AgriFormHelper !== 'undefined' && window.AgriFormHelper.generateUUID)
            ? window.AgriFormHelper.generateUUID()
            : ('uuid_pstep_' + Date.now() + '_' + Math.random().toString(36).substring(2, 8));
        const localId = uuid;
        const rawNomor = (data.nomor || '1').toString().trim();
        const numPart = parseInt(rawNomor.replace(/[^0-9]/g, ''), 10);
        const urutan = !isNaN(numPart) && numPart > 0 ? numPart : 999;

        const photosBase64 = data.photos_base64 || [];
        const photoItems = photosBase64.map(b64 => ({
            url: b64,
            public_id: null,
            storage_type: 'offline_base64'
        }));

        const record = {
            id: localId,
            server_id: null,
            uuid: uuid,
            client_id: localId,
            planting_seed_id: seedId,
            nomor: rawNomor,
            urutan: urutan,
            judul: data.judul || 'Langkah Baru',
            waktu: data.waktu || null,
            deskripsi: data.deskripsi || '-',
            tips: data.tips || null,
            foto: photoItems,
            foto_urls: photosBase64,
            foto_count: photosBase64.length,
            is_synced: false,
            sync_status: 'pending',
            created_at: new Date().toISOString(),
            updated_at: new Date().toISOString()
        };

        stepStore.put(record);
        queueStore.add({
            uuid: uuid,
            type: 'planting_step',
            action: 'create_step',
            local_id: localId,
            data: { planting_seed_id: seedId, ...data },
            sync_status: 'pending',
            timestamp: Date.now()
        });

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(record);
            };
        });
    }

    async updatePlantingStepOffline(stepId, data) {
        const tx = await this.getTransaction(['planting_steps', 'sync_queue'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(stepId, 'offline_pstep_');
        const targetKey = isLocal ? String(stepId) : ('srv_' + stepId);
        const req = stepStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: stepId };
                let existingPhotos = Array.isArray(current.foto) ? current.foto : [];

                if (Array.isArray(data.deleted_photos) && data.deleted_photos.length > 0) {
                    const toDelete = new Set(data.deleted_photos);
                    existingPhotos = existingPhotos.filter(p => {
                        const url = (p && typeof p === 'object') ? (p.url || p.public_id) : p;
                        return !toDelete.has(url);
                    });
                }

                const newBase64 = data.photos_base64 || [];
                const newPhotoItems = newBase64.map(b64 => ({
                    url: b64,
                    public_id: null,
                    storage_type: 'offline_base64'
                }));

                const allPhotos = [...existingPhotos, ...newPhotoItems];
                const allUrls = allPhotos.map(p => (p && typeof p === 'object') ? (p.url || '') : String(p));

                const rawNomor = (data.nomor || current.nomor || '1').toString().trim();
                const numPart = parseInt(rawNomor.replace(/[^0-9]/g, ''), 10);
                const urutan = !isNaN(numPart) && numPart > 0 ? numPart : (current.urutan || 999);

                const updated = {
                    ...current,
                    ...data,
                    nomor: rawNomor,
                    urutan: urutan,
                    foto: allPhotos,
                    foto_urls: allUrls,
                    foto_count: allPhotos.length,
                    is_synced: false
                };

                stepStore.put(updated);
                queueStore.add({
                    type: 'planting_step',
                    action: 'update_step',
                    data: { id: current.id || stepId, ...data },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async deletePlantingStepOffline(stepId) {
        const tx = await this.getTransaction(['planting_steps', 'sync_queue'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(stepId, 'offline_pstep_');
        const targetKey = isLocal ? String(stepId) : ('srv_' + stepId);
        stepStore.delete(targetKey);

        if (isLocal) {
            this._removeQueuedLocalMutations(queueStore, targetKey, ['planting_step']);
        } else {
            queueStore.add({
                type: 'planting_step',
                action: 'delete_step',
                data: { id: stepId },
                timestamp: Date.now()
            });
        }

        return new Promise((resolve) => {
            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async uploadPlantingStepPhotosOffline(stepId, photosBase64) {
        const tx = await this.getTransaction(['planting_steps', 'sync_queue'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(stepId, 'offline_pstep_');
        const targetKey = isLocal ? String(stepId) : ('srv_' + stepId);
        const req = stepStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: stepId };
                const existingPhotos = Array.isArray(current.foto) ? current.foto : [];
                const newItems = (photosBase64 || []).map(b64 => ({
                    url: b64,
                    public_id: null,
                    storage_type: 'offline_base64'
                }));
                const allPhotos = [...existingPhotos, ...newItems];
                const allUrls = allPhotos.map(p => (p && typeof p === 'object') ? (p.url || '') : String(p));

                const updated = {
                    ...current,
                    foto: allPhotos,
                    foto_urls: allUrls,
                    foto_count: allPhotos.length,
                    is_synced: false
                };
                stepStore.put(updated);

                queueStore.add({
                    type: 'planting_step',
                    action: 'upload_step_photos',
                    data: { step_id: current.id || stepId, photos_base64: photosBase64 },
                    timestamp: Date.now()
                });
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }

    async deletePlantingStepPhotoOffline(stepId, photoUrl) {
        const tx = await this.getTransaction(['planting_steps', 'sync_queue'], 'readwrite');
        const stepStore = tx.objectStore('planting_steps');
        const queueStore = tx.objectStore('sync_queue');

        const isLocal = this._isLocalOfflineId(stepId, 'offline_pstep_');
        const targetKey = isLocal ? String(stepId) : ('srv_' + stepId);
        const req = stepStore.get(targetKey);

        return new Promise((resolve) => {
            req.onsuccess = () => {
                const current = req.result || { client_id: targetKey, id: stepId };
                const existingPhotos = Array.isArray(current.foto) ? current.foto : [];
                const remaining = existingPhotos.filter(p => {
                    const u = (p && typeof p === 'object') ? (p.url || p.public_id) : p;
                    return u !== photoUrl;
                });
                const allUrls = remaining.map(p => (p && typeof p === 'object') ? (p.url || '') : String(p));

                const updated = {
                    ...current,
                    foto: remaining,
                    foto_urls: allUrls,
                    foto_count: remaining.length,
                    is_synced: false
                };
                stepStore.put(updated);

                if (!isLocal) {
                    queueStore.add({
                        type: 'planting_step',
                        action: 'delete_step_photo',
                        data: { step_id: stepId, photo_url: photoUrl },
                        timestamp: Date.now()
                    });
                }
            };

            tx.oncomplete = () => {
                window.dispatchEvent(new CustomEvent('agri:data-changed'));
                resolve(true);
            };
        });
    }
}

export const offlineStore = new AgriOfflineStore();
window.AgriOfflineStore = offlineStore;
