
const AlumniAPI = {

    apiUrl: '../public/api/alumni.php',

    // Retrieve all alumni records
    async getAll() {
        const response = await fetch(this.apiUrl);
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Unable to retrieve alumni.');
        }

        return result.data;
    },

    // Retrieve one alumnus
    async getById(id) {
        const response = await fetch(`${this.apiUrl}?id=${encodeURIComponent(id)}`);
        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Alumni record not found.');
        }

        return result.data;
    },

    // Create a new alumni record
    async create(data) {
        return this.send('POST', data);
    },

    // Update an existing alumni record
    async update(id, data) {
        return this.send('PUT', {
            ...data,
            alumni_id: id
        }, id);
    },

    // Delete an alumni record
    async delete(id) {
        return this.send('DELETE', { alumni_id: id }, id);
    },

    // Send requests to the PHP API
    async send(method, data, id = null) {

        const csrfToken = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        if (!csrfToken) {
            throw new Error('Security token not found. Refresh the page.');
        }

        const url = id
            ? `${this.apiUrl}?id=${encodeURIComponent(id)}`
            : this.apiUrl;

        const response = await fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify(data)
        });

        const result = await response.json();

        if (!response.ok) {
            throw new Error(result.message || 'Request failed.');
        }

        return result;
    }
};

window.AlumniAPI = AlumniAPI;
