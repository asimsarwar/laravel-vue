// Template Section means (HTML Section + CSS Section + JS Section)
<template>
  <div class="user-form-container">
    <div class="glass-wrapper">
      <PageHeader :title="isEditing ? 'Edit Product' : 'Add New Product'" />

      <div class="nav-links">
        <router-link to="/products" class="back-link"
          >Back to product Listing</router-link
        >
      </div>

      <div class="user-form">
        <form @submit.prevent="handleSubmit">
          <div class="form-group">
            <label>Product Name</label>
            <input
              ref="nameInput"
              v-model="form.name"
              type="text"
              placeholder="Enter product name"
              required
            />
          </div>
          <div class="form-group">
            <label>Price ($)</label>
            <input
              v-model="form.price"
              type="number"
              step="0.01"
              placeholder="0.00"
              required
            />
          </div>
          <div class="form-group">
            <label>Stock (Pcs)</label>
            <input
              v-model="form.stock"
              type="number"
              step="1"
              placeholder="0"
              required
            />
          </div>
          <div class="form-group">
            <label>Description</label>
            <textarea
              v-model="form.description"
              placeholder="Enter product description"
              rows="4"
            ></textarea>
          </div>
          <div class="form-actions">
            <button
              type="submit"
              :disabled="productStore.isLoading"
              class="submit-btn"
            >
              {{ isEditing ? "Update Product" : "Save Product" }}
            </button>
            <router-link to="/products" class="cancel-btn">Cancel</router-link>
          </div>
        </form>
      </div>

      <!-- Error Message -->
      <div v-if="productStore.error" class="error">
        {{ productStore.error }}
      </div>
    </div>
  </div>
</template>

<script>
/**
 * ProductForm Component
 * Used for creating and editing products.
 * Lifecycle Hooks,  onMounted, onUnmounted
 */
import { ref, onMounted, onUnmounted, computed, watch } from "vue";
import { useRoute, useRouter } from "vue-router";
import { useProductStore } from "../../stores/productStore";
import productService from "../../services/productService";
import PageHeader from "../common/PageHeader.vue";

// Props: Data passed from a parent component down to a child component.
export default {
  components: {
    PageHeader,
  },
  setup() {
    const route = useRoute();
    const router = useRouter();
    const productStore = useProductStore();

    const isEditing = computed(() => !!route.params.id);
    const productId = route.params.id;

    // reactive form data where values are initialized to empty strings
    // because we are using v-model to bind the form data to the input fields
    // ref means reactive
    const form = ref({
      name: "",
      price: "",
      stock: "",
      description: "",
    });

    /**
     * Watcher Examples
     * 1. Watching a specific property in the ref object
     * 2. Performing a side effect (logging/warning) when data changes
     */

    // Watcher for Name Changes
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

    // Watcher for Price Changes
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

    onMounted(async () => {
      console.log("ProductForm: Component mounted");

      // Lifecycle: Autofocus
      if (nameInput.value) {
        nameInput.value.focus();
      }

      if (isEditing.value) {
        try {
          const data = await productService.getProductById(productId);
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
      }
    });

    onUnmounted(() => {
      console.log("ProductForm: Component unmounted");
    });

    const handleSubmit = async () => {
      try {
        if (isEditing.value) {
          await productStore.editProduct(productId, form.value);
        } else {
          await productStore.addProduct(form.value);
        }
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
/* Reusing styles from UserForm for consistency */
.user-form-container {
  min-height: 100vh;
  padding: 40px 20px;
  background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)),
    url("../../assets/dashboard_bg.png");
  background-size: cover;
  background-position: center;
  background-attachment: fixed;
  background-color: #1a1a2e;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
}

.glass-wrapper {
  width: 100%;
  max-width: 500px;
  background: rgba(255, 255, 255, 0.05);
  padding: 40px;
  border-radius: 24px;
  backdrop-filter: blur(15px);
  border: 1px solid rgba(255, 255, 255, 0.1);
  box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  text-align: left;
}

h2 {
  margin: 0 0 10px 0;
  font-size: 2.2rem;
  text-align: center;
  text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
}

.nav-links {
  margin-bottom: 30px;
  text-align: center;
}

.back-link {
  color: #a0a0c0;
  text-decoration: none;
  font-size: 0.9rem;
  transition: color 0.2s;
}

.back-link:hover {
  color: #ffffff;
}

.user-form {
  margin-top: 10px;
}

.form-group {
  margin-bottom: 20px;
}

.form-group label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #e0e0e0;
  font-size: 0.95rem;
}

.form-group input,
.form-group textarea {
  width: 100%;
  padding: 12px 16px;
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.1);
  border-radius: 10px;
  color: white;
  font-size: 1rem;
  transition: all 0.2s;
}

.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  background: rgba(255, 255, 255, 0.12);
  border-color: #4caf50;
  box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
}

.form-actions {
  display: flex;
  flex-direction: column;
  gap: 12px;
  margin-top: 30px;
}

.submit-btn {
  padding: 14px;
  background-color: #4caf50;
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
  font-size: 1rem;
  font-weight: bold;
  transition: all 0.2s;
  width: 100%;
}

.submit-btn:hover:not(:disabled) {
  background-color: #43a047;
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
}

.submit-btn:disabled {
  background-color: rgba(255, 255, 255, 0.1);
  color: rgba(255, 255, 255, 0.3);
  cursor: not-allowed;
}

.cancel-btn {
  padding: 12px;
  background-color: transparent;
  color: #a0a0c0;
  text-decoration: none;
  border-radius: 10px;
  text-align: center;
  font-weight: 600;
  transition: all 0.2s;
  border: 1px solid rgba(255, 255, 255, 0.1);
}

.cancel-btn:hover {
  background-color: rgba(255, 255, 255, 0.05);
  color: white;
  border-color: rgba(255, 255, 255, 0.3);
}

.error {
  color: #ff5252;
  margin-top: 25px;
  text-align: center;
  padding: 12px;
  background: rgba(255, 82, 82, 0.1);
  border-radius: 10px;
  border: 1px solid rgba(255, 82, 82, 0.3);
  font-size: 0.9rem;
}
</style>
