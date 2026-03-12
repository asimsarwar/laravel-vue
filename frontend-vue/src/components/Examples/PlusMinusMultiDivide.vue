<template>
  <MainLayout>
    <div class="output-text-container mb-5">
      <h1 class="output-text m-0">
        {{ counter_value }}
      </h1>
    </div>
    <div class="row g-4 mb-5">
      <div
        class="col-lg-3 col-md-6 col-sm-12 d-flex align-items-center justify-content-center"
      >
        <button
          class="btn-grad-green w-100"
          @click="performOperations('add')"
          type="button"
        >
          Add 10
        </button>
      </div>
      <div
        class="col-lg-3 col-md-6 col-sm-12 d-flex align-items-center justify-content-center"
      >
        <button
          class="btn-grad-purple w-100"
          @click="performOperations('subtract')"
          type="button"
        >
          Subtract 10
        </button>
      </div>
      <div
        class="col-lg-3 col-md-6 col-sm-12 d-flex align-items-center justify-content-center"
      >
        <button
          class="btn-grad-red w-100"
          @click="performOperations('multiply')"
          type="button"
        >
          Multiply By 10
        </button>
      </div>
      <div
        class="col-lg-3 col-md-6 col-sm-12 d-flex align-items-center justify-content-center"
      >
        <button
          class="btn-grad-blue w-100"
          @click="performOperations('divide')"
          type="button"
        >
          Divide By 10
        </button>
      </div>
    </div>

    <div class="d-flex align-items-center justify-content-center mb-5">
      <ChildComponent
        :receivedValue="counter_value"
        @notifyParent="handleChildNotification"
      />
    </div>

    <div class="d-flex flex-column align-items-center gap-3">
      <button
        class="btn-grad-blue"
        @click="performRouterQueryParams"
        type="button"
      >
        Router Query Params
      </button>
      <button
        class="btn-grad-blue"
        @click="performRouterHashData"
        type="button"
      >
        Router Hash Data
      </button>
    </div>
  </MainLayout>
</template>

<script>
import useOperations from "@/composables/operations.js";
import { ref } from "vue";
import { useRouter } from "vue-router";
import ChildComponent from "@/components/Examples/ChildComponent.vue";
import MainLayout from "@/components/common/MainLayout.vue";
// import "bootstrap/dist/css/bootstrap.min.css";
// import "bootstrap";

export default {
  components: {
    ChildComponent,
    MainLayout,
  },
  setup() {
    const counter_value = ref(0);
    const { addition, subtraction, multiplication, division } = useOperations();
    const router = useRouter();

    const performOperations = (operation) => {
      switch (operation) {
        case "add":
          counter_value.value = addition(counter_value.value, 10);
          break;
        case "subtract":
          counter_value.value = subtraction(counter_value.value, 10);
          break;
        case "multiply":
          counter_value.value = multiplication(counter_value.value, 10);
          break;
        case "divide":
          counter_value.value = division(counter_value.value, 10);
          break;
        default:
          counter_value.value = 0;
          break;
      }
    };

    const handleChildNotification = (data) => {
      console.log("Received emit from child:", data);
      alert(`Parent received notification from Child: ${data}`);
    };

    const performRouterQueryParams = () => {
      router.push({ query: { test: "123", debug: "true" } });
    };

    const performRouterHashData = () => {
      router.push({ hash: "#section1" });
    };

    return {
      counter_value,
      performOperations,
      handleChildNotification,
      performRouterQueryParams,
      performRouterHashData,
    };
  },
};
</script>

<style scoped>
.output-text-container {
  padding: 30px;
  background-image: linear-gradient(
    to right,
    rgb(229, 45, 39) 0%,
    rgb(179, 18, 23) 51%,
    rgb(229, 45, 39) 100%
  );
  border-radius: 16px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
}
.output-text {
  font-size: 80px;
  color: #fff;
  font-weight: bold;
}

.btn-grad-green, .btn-grad-purple, .btn-grad-red, .btn-grad-blue {
  padding: 15px 25px;
  border: none;
  border-radius: 12px;
  color: white;
  font-weight: bold;
  transition: 0.3s;
  text-transform: uppercase;
}

.btn-grad-green { background-image: linear-gradient(to right, #1D976C 0%, #93F9B9 51%, #1D976C 100%); }
.btn-grad-purple { background-image: linear-gradient(to right, #6a11cb 0%, #2575fc 51%, #6a11cb 100%); }
.btn-grad-red { background-image: linear-gradient(to right, #eb3349 0%, #f45c43 51%, #eb3349 100%); }
.btn-grad-blue { background-image: linear-gradient(to right, #2193b0 0%, #6dd5ed 51%, #2193b0 100%); }

.btn-grad-green:hover, .btn-grad-purple:hover, .btn-grad-red:hover, .btn-grad-blue:hover {
  background-position: right center;
  transform: translateY(-2px);
}
</style>
