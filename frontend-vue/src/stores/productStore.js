import { defineStore } from 'pinia';
import productService from '../services/productService';

/**
 * Store for managing product state and CRUD actions.
 */
export const useProductStore = defineStore('productStore', {
    state: () => ({
        products: [],
        isLoading: false,
        error: null
    }),

    actions: {
        /**
         * Fetch all products and update state.
         */
        async fetchProducts() {
            this.isLoading = true;
            this.error = null;
            try {
                const data = await productService.getProducts();
                // Assuming backend returns an object with a products array or the array itself
                this.products = data.products || data;
            } catch (err) {
                this.error = err.message || 'Failed to fetch products';
                console.error(err);
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Add a new product and refresh list.
         * @param {Object} productData 
         */
        async addProduct(productData) {
            this.isLoading = true;
            this.error = null;
            try {
                await productService.createProduct(productData);
                await this.fetchProducts();
            } catch (err) {
                this.error = err.message || 'Failed to add product';
                throw err;
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Update an existing product and refresh list.
         * @param {number|string} id 
         * @param {Object} productData 
         */
        async editProduct(id, productData) {
            this.isLoading = true;
            this.error = null;
            try {
                await productService.updateProduct(id, productData);
                await this.fetchProducts();
            } catch (err) {
                this.error = err.message || 'Failed to update product';
                throw err;
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Remove a product by ID.
         * @param {number|string} id 
         */
        async removeProduct(id) {
            this.isLoading = true;
            this.error = null;
            try {
                await productService.deleteProduct(id);
                this.products = this.products.filter(p => p.id !== id);
            } catch (err) {
                this.error = err.message || 'Failed to delete product';
                console.error(err);
            } finally {
                this.isLoading = false;
            }
        }
    }
});
