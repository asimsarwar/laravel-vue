<template>
  <div class="user-list-container">
    <div class="glass-wrapper">
      <div class="header-actions">
        <PageHeader title="Product Listing" />
        <router-link to="/products/create" class="create-btn"
          >Add New Product</router-link
        >
      </div>

      <div class="nav-links">
        <router-link to="/dashboard" class="back-btn"
          >Back to Dashboard</router-link
        >
      </div>

      <!-- Error Message -->
      <div v-if="productStore.error" class="error">
        {{ productStore.error }}
      </div>

      <div class="user-list">
        <div v-if="productStore.isLoading" class="loading">
          Loading products...
        </div>
        <table v-else>
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Value</th>
              <th>Description</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="(product, index) in productStore.products"
              :key="product.id"
            >
              <td>{{ index + 1 }}</td>
              <td>{{ product.name }}</td>
              <td>${{ product.price }}</td>
              <td>{{ product.stock }}</td>
              <td>${{ (product.price * product.stock).toFixed(2) }}</td>
              <td>{{ product.description || "No description" }}</td>
              <td>
                <router-link
                  :to="`/products/${product.id}/edit`"
                  class="edit-btn"
                  >Edit</router-link
                >
                <button @click="deleteProduct(product.id)" class="delete-btn">
                  Delete
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot v-if="productStore.products.length > 0">
            <tr class="total-row">
              <td colspan="3" class="total-label">Total Inventory Value:</td>
              <td colspan="4" class="total-amount">
                ${{ totalValue.toFixed(2) }}
              </td>
            </tr>
          </tfoot>
        </table>
        <div
          v-if="!productStore.isLoading && productStore.products.length === 0"
          class="empty-state"
        >
          No products found. Add your first product!
        </div>
      </div>
    </div>
  </div>
</template>

<script>
/**
 * ProductList Component
 * Displays a list of products in a table format.
 */
import { onMounted, onUnmounted, computed } from "vue";
import { useProductStore } from "../../stores/productStore";
import PageHeader from "../common/PageHeader.vue";

export default {
  components: {
    PageHeader,
  },
  setup() {
    const productStore = useProductStore();

    onMounted(() => {
      console.log("ProductList: Component mounted");
      productStore.fetchProducts();
    });

    onUnmounted(() => {
      console.log("ProductList: Component unmounted");
    });

    // Computed Property: Cached calculation of total inventory value
    const totalValue = computed(() => {
      return productStore.products.reduce(
        (acc, p) => acc + p.price * p.stock,
        0
      );
    });

    const deleteProduct = async (id) => {
      if (confirm("Are you sure you want to delete this product?")) {
        await productStore.removeProduct(id);
      }
    };

    return {
      productStore,
      deleteProduct,
      totalValue,
    };
  },
};
</script>

<style scoped>
/* Reusing styles from UserList for consistency */
.user-list-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e;
  color: #ffffff;
}

.glass-wrapper {
  max-width: 1000px;
  margin: 0 auto;
  background: rgba(255, 255, 255, 0.05);
  padding: 30px;
  border-radius: 20px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
}

.header-actions {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
}

h2 {
  margin: 0;
  font-size: 2rem;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

.nav-links {
  margin-bottom: 25px;
  text-align: left;
}

.create-btn {
  padding: 10px 20px;
  background-color: #4caf50;
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: bold;
  transition: all 0.2s;
}

.create-btn:hover {
  background-color: #43a047;
  transform: translateY(-2px);
}

.back-btn {
  padding: 10px 20px;
  background-color: rgba(255, 255, 255, 0.1);
  color: white;
  text-decoration: none;
  border-radius: 8px;
  font-weight: bold;
  transition: all 0.2s;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.back-btn:hover {
  background-color: rgba(255, 255, 255, 0.2);
}

.error {
  color: #ff5252;
  margin-bottom: 20px;
  text-align: left;
  padding: 10px;
  background: rgba(255, 82, 82, 0.1);
  border-radius: 8px;
  border: 1px solid rgba(255, 82, 82, 0.3);
}

.user-list {
  text-align: left;
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 8px;
  margin-top: 10px;
}

th {
  padding: 15px;
  text-align: left;
  background-color: rgba(255, 255, 255, 0.1);
  color: #e0e0e0;
  font-weight: 600;
  text-transform: uppercase;
  font-size: 0.85rem;
  letter-spacing: 1px;
}

th:first-child {
  border-radius: 8px 0 0 8px;
}
th:last-child {
  border-radius: 0 8px 8px 0;
}

td {
  padding: 15px;
  background-color: rgba(255, 255, 255, 0.03);
  border-top: 1px solid rgba(255, 255, 255, 0.05);
  border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

td:first-child {
  border-radius: 8px 0 0 8px;
}
td:last-child {
  border-radius: 0 8px 8px 0;
}

tr:hover td {
  background-color: rgba(255, 255, 255, 0.08);
}

.edit-btn {
  padding: 8px 16px;
  background-color: #2196f3;
  color: white;
  text-decoration: none;
  border-radius: 6px;
  margin-right: 8px;
  display: inline-block;
  font-size: 13px;
  font-weight: bold;
  transition: all 0.2s;
}

.edit-btn:hover {
  background-color: #1e88e5;
  transform: translateY(-1px);
}

.delete-btn {
  padding: 8px 16px;
  background-color: #f44336;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 13px;
  font-weight: bold;
  transition: all 0.2s;
}

.delete-btn:hover {
  background-color: #d32f2f;
  transform: translateY(-1px);
}

.loading,
.empty-state {
  padding: 40px;
  text-align: center;
  font-style: italic;
  opacity: 0.7;
}

.total-row td {
  background-color: rgba(76, 175, 80, 0.15); /* Subtle green background */
  font-weight: bold;
  border-top: 2px solid rgba(76, 175, 80, 0.3);
}

.total-label {
  text-align: right;
  font-size: 1.1rem;
}

.total-amount {
  font-size: 1.2rem;
  color: #4caf50;
  text-align: left;
  padding-left: 20px;
}
</style>
