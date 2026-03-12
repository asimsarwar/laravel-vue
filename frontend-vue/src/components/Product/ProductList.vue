<template>
  <MainLayout>
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="fw-bold mb-0 text-dark">Product Listing</h2>
      <router-link to="/products/create" class="btn btn-success px-4 py-2 shadow-sm rounded-pill">
        <i class="bi bi-plus-lg me-2"></i> Add New Product
      </router-link>
    </div>

    <!-- Error Message -->
    <div v-if="productStore.error" class="alert alert-danger shadow-sm mb-4" role="alert">
      <i class="bi bi-exclamation-octagon me-2"></i> {{ productStore.error }}
    </div>

    <div class="card border-0 shadow-sm overflow-hidden">
      <div v-if="productStore.isLoading" class="text-center py-5">
        <div class="spinner-border text-primary mb-3" role="status"></div>
        <p class="text-muted mb-0">Loading products...</p>
      </div>

      <div v-else class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light text-secondary small text-uppercase fw-bold">
            <tr>
              <th class="ps-4">#</th>
              <th>Name</th>
              <th>Price</th>
              <th>Stock</th>
              <th>Value</th>
              <th class="text-end pe-4">Actions</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(product, index) in productStore.products" :key="product.id">
              <td class="ps-4 text-muted">{{ index + 1 }}</td>
              <td class="fw-bold text-success">{{ product.name }}</td>
              <td class="text-dark fw-semibold">${{ product.price }}</td>
              <td>
                <span :class="['badge rounded-pill px-3 py-2', product.stock > 10 ? 'bg-light text-dark shadow-sm' : 'bg-danger']">
                  {{ product.stock }} in stock
                </span>
              </td>
              <td class="text-dark fw-bold">${{ (product.price * product.stock).toFixed(2) }}</td>
              <td class="text-end pe-4">
                <div class="btn-group shadow-sm">
                  <router-link :to="`/products/${product.id}/edit`" class="btn btn-sm btn-outline-primary" title="Edit">
                    <i class="bi bi-pencil"></i>
                  </router-link>
                  <button @click="deleteProduct(product.id)" class="btn btn-sm btn-outline-danger" title="Delete">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
          <tfoot v-if="productStore.products.length > 0">
            <tr class="table-active">
              <td colspan="4" class="text-end fw-bold py-3">Total Inventory Value:</td>
              <td colspan="2" class="fw-bold text-success fs-5 py-3 pe-4 text-end">
                ${{ totalValue.toFixed(2) }}
              </td>
            </tr>
          </tfoot>
        </table>
      </div>

      <div v-if="!productStore.isLoading && productStore.products.length === 0" class="text-center py-5 bg-light">
        <i class="bi bi-box-seam display-1 text-muted opacity-25 mb-3 d-block"></i>
        <p class="text-muted mb-0">No products found. Add your first product!</p>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { onMounted, computed } from "vue";
import { useProductStore } from "../../stores/productStore";
import MainLayout from "../common/MainLayout.vue";

export default {
  components: {
    MainLayout,
  },
  setup() {
    const productStore = useProductStore();

    onMounted(() => {
      productStore.fetchProducts();
    });

    const totalValue = computed(() => {
      return productStore.products.reduce(
        (acc, p) => acc + (p.price || 0) * (p.stock || 0),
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
.table thead th {
  border-top: none;
  font-size: 0.8rem;
}
.btn-group .btn {
  padding: 0.25rem 0.5rem;
}
</style>
