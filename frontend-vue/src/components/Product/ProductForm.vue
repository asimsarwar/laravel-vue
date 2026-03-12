<template>
  <MainLayout>
    <div class="row justify-content-center py-4">
      <div class="col-md-8 col-lg-6">
        <div class="card border-0 shadow-sm p-4">
          <div class="text-center mb-4">
            <h2 class="fw-bold text-dark">
              {{ isEditing ? "Edit Product" : "Add New Product" }}
            </h2>
            <p class="text-muted small">
              All fields marked with * are required.
            </p>
          </div>

          <form @submit.prevent="handleSubmit">
            <div class="mb-3">
              <label class="form-label fw-semibold text-dark"
                >Product Name *</label
              >
              <input
                ref="nameInput"
                v-model="form.name"
                type="text"
                class="form-control form-control-lg shadow-sm"
                placeholder="Enter product name"
                required
              />
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-6">
                <label class="form-label fw-semibold text-dark"
                  >Price ($) *</label
                >
                <div class="input-group">
                  <span class="input-group-text bg-light">$</span>
                  <input
                    v-model="form.price"
                    type="number"
                    step="0.01"
                    class="form-control form-control-lg shadow-sm"
                    placeholder="0.00"
                    required
                  />
                </div>
              </div>
              <div class="col-md-6">
                <label class="form-label fw-semibold text-dark"
                  >Stock (Pcs) *</label
                >
                <input
                  v-model="form.stock"
                  type="number"
                  step="1"
                  class="form-control form-control-lg shadow-sm"
                  placeholder="0"
                  required
                />
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label fw-semibold text-dark"
                >Description</label
              >
              <textarea
                v-model="form.description"
                class="form-control shadow-sm"
                placeholder="Enter product description"
                rows="4"
              ></textarea>
            </div>

            <div class="d-grid gap-2">
              <button
                type="submit"
                :disabled="productStore.isLoading"
                class="btn btn-success btn-lg py-3 fw-bold shadow-sm"
              >
                <i class="bi bi-save me-2"></i>
                {{ isEditing ? "Update Product" : "Save Product" }}
              </button>
              <router-link
                to="/products"
                class="btn btn-outline-secondary py-2 border-0"
              >
                Cancel
              </router-link>
            </div>
          </form>

          <!-- Error Message -->
          <div
            v-if="productStore.error"
            class="alert alert-danger mt-4 py-2 text-center"
            role="alert"
          >
            <small>{{ productStore.error }}</small>
          </div>
        </div>
      </div>
    </div>
  </MainLayout>
</template>

<script>
import { ref, onMounted, onUnmounted, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProductStore } from "../../stores/productStore";
import productService from "../../services/productService";
import MainLayout from "../common/MainLayout.vue";

export default {
  components: {
    MainLayout,
  },
  setup() {
    const route = useRoute();
    const router = useRouter();
    const productStore = useProductStore();

    const isEditing = computed(() => !!route.params.id);
    const productId = computed(() => route.params.id);

    const form = ref({
      name: "",
      price: "",
      stock: "",
      description: "",
    });

    const resetForm = () => {
      form.value = {
        name: "",
        price: "",
        stock: "",
        description: "",
      };
    };

    watch(
      () => form.value.name,
      (newName, oldName) => {
        if (newName !== oldName && oldName !== "") {
          console.log(
            `Watcher: Product name changed from "${oldName}" to "${newName}"`
          );
        }
      }
    );

    watch(
      () => form.value.price,
      (newPrice) => {
        if (newPrice > 1000) {
          console.warn(
            "Watcher Warning: This is a premium priced product (> $1000)!"
          );
        }
      }
    );

    const nameInput = ref(null);

    watch(
      () => route.params.id,
      async (newId, oldId) => {
        // We removed the `newId !== oldId` check from the outer block so it always runs on mount
        if (newId) {
          try {
            const data = await productService.getProductById(newId);
            const p = data.product || data;
            form.value = {
              name: p.name,
              price: p.price,
              stock: p.stock,
              description: p.description || "",
            };
          } catch (error) {
            console.error("Failed to fetch product details:", error);
          }
        } else {
          // Reset form for adding a new product
          resetForm();
        }
      },
      { immediate: true }
    );

    onMounted(() => {
      console.log("ProductForm: Component mounted");
      resetForm();
    });
    onUnmounted(() => {
      productStore.error = null;
      console.log("ProductForm: Component unmounted");
    });

    const handleSubmit = async () => {
      try {
        if (isEditing.value) {
          await productStore.editProduct(productId.value, form.value);
        } else {
          await productStore.addProduct(form.value);
        }
        // reset form here
        resetForm();
        router.push("/products");
      } catch (error) {
        console.error("Operation failed:", error);
      }
    };

    return {
      productStore,
      form,
      isEditing,
      handleSubmit,
      nameInput,
    };
  },
};
</script>

<style scoped>
.form-control:focus {
  border-color: #198754;
  box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
}
</style>
