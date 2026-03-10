import api from './api';

/**
 * Service for Product CRUD operations.
 */
const productService = {
    /**
     * Fetch all products.
     */
    async getProducts() {
        const response = await api.get('/products');
        return response.data;
    },

    /**
     * Fetch a single product by ID.
     * @param {number|string} id 
     */
    async getProductById(id) {
        const response = await api.get(`/products/${id}`);
        return response.data;
    },

    /**
     * Create a new product.
     * @param {Object} productData 
     */
    async createProduct(productData) {
        const response = await api.post('/products', productData);
        return response.data;
    },

    /**
     * Update an existing product.
     * @param {number|string} id 
     * @param {Object} productData 
     */
    async updateProduct(id, productData) {
        const response = await api.put(`/products/${id}`, productData);
        return response.data;
    },

    /**
     * Delete a product.
     * @param {number|string} id 
     */
    async deleteProduct(id) {
        const response = await api.delete(`/products/${id}`);
        return response.data;
    }
};

export default productService;
