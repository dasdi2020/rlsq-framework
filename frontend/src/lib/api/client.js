/**
 * Client HTTP pour l'API. Ajoutez la gestion JWT selon vos besoins.
 */
export async function api(path, options = {}) {
    const headers = { 'Content-Type': 'application/json', ...options.headers };
    const token = localStorage.getItem('access_token');
    if (token) headers['Authorization'] = `Bearer ${token}`;

    return fetch(path, { ...options, headers });
}

export const get = (path) => api(path).then(r => r.json());
export const post = (path, data) => api(path, { method: 'POST', body: JSON.stringify(data) }).then(r => r.json());
export const put = (path, data) => api(path, { method: 'PUT', body: JSON.stringify(data) }).then(r => r.json());
export const del = (path) => api(path, { method: 'DELETE' }).then(r => r.json());
