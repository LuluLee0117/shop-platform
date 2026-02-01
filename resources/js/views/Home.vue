<template>
  <div>
    <!-- Hero 幻燈片區塊 - 日系懷舊風格 -->
    <section class="relative min-h-screen overflow-hidden">
      <!-- 幻燈片背景 -->
      <div class="absolute inset-0">
        <transition-group name="fade" tag="div">
          <div
            v-for="(slide, index) in slides"
            :key="slide.id || index"
            v-show="currentSlide === index"
            class="absolute inset-0"
          >
            <!-- 背景圖片或漸層 -->
            <div 
              v-if="slide.image" 
              class="absolute inset-0 bg-cover bg-center"
              :style="{ backgroundImage: `url(${slide.image})` }"
            >
              <!-- 深色遮罩 -->
              <div class="absolute inset-0 bg-black/50"></div>
            </div>
            <div v-else :class="slide.bgClass || 'bg-gradient-to-br from-stone-900 via-stone-800 to-amber-950'" class="absolute inset-0"></div>
            <!-- 復古紙張紋理 -->
            <div class="absolute inset-0 opacity-[0.03]" style="background-image: url('data:image/svg+xml,%3Csvg viewBox=%270 0 200 200%27 xmlns=%27http://www.w3.org/2000/svg%27%3E%3Cfilter id=%27noise%27%3E%3CfeTurbulence type=%27fractalNoise%27 baseFrequency=%270.85%27 numOctaves=%274%27 stitchTiles=%27stitch%27/%3E%3C/filter%3E%3Crect width=%27100%25%27 height=%27100%25%27 filter=%27url(%23noise)%27/%3E%3C/svg%3E');"></div>
            <!-- 暗角效果 -->
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_center,transparent_30%,rgba(0,0,0,0.4)_100%)]"></div>
          </div>
        </transition-group>
      </div>

      <!-- 日式裝飾元素 -->
      <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-amber-700/60 to-transparent"></div>
      <div class="absolute bottom-0 left-0 w-full h-1 bg-gradient-to-r from-transparent via-amber-700/60 to-transparent"></div>
      
      <!-- 和風角落裝飾 -->
      <div class="absolute top-8 left-8 w-20 h-20 border-l-2 border-t-2 border-amber-600/30"></div>
      <div class="absolute top-8 right-8 w-20 h-20 border-r-2 border-t-2 border-amber-600/30"></div>
      <div class="absolute bottom-8 left-8 w-20 h-20 border-l-2 border-b-2 border-amber-600/30"></div>
      <div class="absolute bottom-8 right-8 w-20 h-20 border-r-2 border-b-2 border-amber-600/30"></div>

      <!-- 主要內容 -->
      <div class="relative min-h-screen flex items-center justify-center px-4">
        <div class="text-center max-w-4xl mx-auto">
          <!-- 日式標籤 -->
          <div class="inline-flex items-center mb-8">
            <span class="w-12 h-px bg-amber-600/50"></span>
            <span class="mx-4 text-amber-200/80 text-sm tracking-[0.3em] font-light">創業 昭和三十一年</span>
            <span class="w-12 h-px bg-amber-600/50"></span>
          </div>

          <!-- 主標題 - 書法風格 -->
          <h1 class="mb-6">
            <span class="block text-7xl md:text-9xl font-bold text-amber-50 tracking-wider" style="font-family: 'Noto Serif TC', serif; text-shadow: 2px 2px 20px rgba(0,0,0,0.5);">
              OOOOO行
            </span>
          </h1>

          <!-- 副標題 -->
          <p class="text-xl md:text-2xl text-amber-100/90 tracking-[0.5em] font-light mb-4">
            南 北 貨 專 門 店
          </p>
          
          <!-- 幻燈片文字 -->
          <transition name="slide-up" mode="out-in">
            <div :key="currentSlide" class="h-20 flex flex-col items-center justify-center">
              <p v-if="slides[currentSlide]?.subtitle" class="text-amber-100/90 text-lg md:text-xl mb-2 tracking-wider">
                {{ slides[currentSlide].subtitle }}
              </p>
              <p class="text-lg md:text-xl text-amber-200/70" style="font-family: 'Noto Serif TC', serif;">
                {{ slides[currentSlide]?.description || slides[currentSlide]?.text }}
              </p>
            </div>
          </transition>

          <!-- 日式分隔線 -->
          <div class="flex items-center justify-center mb-12">
            <div class="w-16 h-px bg-amber-600/40"></div>
            <div class="mx-4 text-amber-500 text-2xl">◆</div>
            <div class="w-16 h-px bg-amber-600/40"></div>
          </div>

          <!-- 按鈕 -->
          <div class="flex flex-col sm:flex-row gap-6 justify-center">
            <router-link to="/products" class="group relative px-12 py-4 bg-amber-800/80 hover:bg-amber-700 border border-amber-600/50 text-amber-50 text-lg tracking-widest transition-all duration-500 overflow-hidden">
              <span class="relative z-10">進 入 選 購</span>
              <div class="absolute inset-0 bg-gradient-to-r from-transparent via-amber-400/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
            </router-link>
            <router-link to="/categories" class="px-12 py-4 border border-amber-600/30 text-amber-200/80 text-lg tracking-widest hover:bg-amber-900/30 hover:border-amber-500/50 transition-all duration-500">
              瀏 覽 分 類
            </router-link>
          </div>

          <!-- 傳承標語 -->
          <div class="mt-16 flex items-center justify-center gap-8 text-amber-300/60">
            <div class="text-center">
              <div class="text-3xl font-light mb-1" style="font-family: 'Noto Serif TC', serif;">壹</div>
              <div class="text-xs tracking-wider">嚴選品質</div>
            </div>
            <div class="w-px h-12 bg-amber-600/30"></div>
            <div class="text-center">
              <div class="text-3xl font-light mb-1" style="font-family: 'Noto Serif TC', serif;">貳</div>
              <div class="text-xs tracking-wider">三代傳承</div>
            </div>
            <div class="w-px h-12 bg-amber-600/30"></div>
            <div class="text-center">
              <div class="text-3xl font-light mb-1" style="font-family: 'Noto Serif TC', serif;">參</div>
              <div class="text-xs tracking-wider">誠信經營</div>
            </div>
          </div>
        </div>
      </div>

      <!-- 幻燈片指示器 -->
      <div class="absolute bottom-12 left-1/2 -translate-x-1/2 flex items-center gap-3">
        <button
          v-for="(slide, index) in slides"
          :key="index"
          @click="goToSlide(index)"
          class="group relative"
        >
          <span 
            :class="[
              'block w-2 h-2 rounded-full transition-all duration-500',
              currentSlide === index ? 'bg-amber-400 w-8' : 'bg-amber-600/40 hover:bg-amber-500/60'
            ]"
          ></span>
        </button>
      </div>

      <!-- 左右切換按鈕 -->
      <button @click="prevSlide" class="absolute left-4 md:left-8 top-1/2 -translate-y-1/2 p-4 text-amber-400/60 hover:text-amber-300 transition-colors">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M15 19l-7-7 7-7" />
        </svg>
      </button>
      <button @click="nextSlide" class="absolute right-4 md:right-8 top-1/2 -translate-y-1/2 p-4 text-amber-400/60 hover:text-amber-300 transition-colors">
        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5l7 7-7 7" />
        </svg>
      </button>

      <!-- 向下滾動 -->
      <div class="absolute bottom-28 left-1/2 -translate-x-1/2 flex flex-col items-center text-amber-500/50">
        <div class="w-px h-8 bg-gradient-to-b from-amber-500/50 to-transparent animate-pulse"></div>
      </div>
    </section>

    <!-- 品牌優勢 - 日式風格 -->
    <section class="py-16 bg-stone-50 border-y border-amber-200/50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 md:gap-12">
          <div class="text-center group">
            <div class="w-16 h-16 mx-auto mb-4 border border-amber-300 rounded-full flex items-center justify-center group-hover:bg-amber-50 transition-colors">
              <span class="text-2xl">品</span>
            </div>
            <div class="font-medium text-stone-700 tracking-wider">品質保證</div>
            <div class="text-sm text-stone-400 mt-1">嚴格把關</div>
          </div>
          <div class="text-center group">
            <div class="w-16 h-16 mx-auto mb-4 border border-amber-300 rounded-full flex items-center justify-center group-hover:bg-amber-50 transition-colors">
              <span class="text-2xl">禮</span>
            </div>
            <div class="font-medium text-stone-700 tracking-wider">精美包裝</div>
            <div class="text-sm text-stone-400 mt-1">送禮首選</div>
          </div>
          <div class="text-center group">
            <div class="w-16 h-16 mx-auto mb-4 border border-amber-300 rounded-full flex items-center justify-center group-hover:bg-amber-50 transition-colors">
              <span class="text-2xl">速</span>
            </div>
            <div class="font-medium text-stone-700 tracking-wider">快速出貨</div>
            <div class="text-sm text-stone-400 mt-1">24H 內寄出</div>
          </div>
          <div class="text-center group">
            <div class="w-16 h-16 mx-auto mb-4 border border-amber-300 rounded-full flex items-center justify-center group-hover:bg-amber-50 transition-colors">
              <span class="text-2xl">心</span>
            </div>
            <div class="font-medium text-stone-700 tracking-wider">用心服務</div>
            <div class="text-sm text-stone-400 mt-1">顧客至上</div>
          </div>
        </div>
      </div>
    </section>

    <!-- 商品分類 - 日式風格 -->
    <section class="py-20 bg-stone-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14">
          <div class="flex items-center justify-center mb-4">
            <span class="w-8 h-px bg-amber-400"></span>
            <span class="mx-4 text-amber-600 text-sm tracking-[0.3em]">商品分類</span>
            <span class="w-8 h-px bg-amber-400"></span>
          </div>
          <h3 class="text-3xl md:text-4xl font-light text-stone-800 tracking-wider" style="font-family: 'Noto Serif TC', serif;">嚴 選 珍 品</h3>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-5">
          <router-link
            v-for="category in categories"
            :key="category.id"
            :to="`/categories/${category.slug}`"
            class="group bg-white border border-stone-200 hover:border-amber-300 transition-all duration-300 overflow-hidden"
          >
            <div class="p-6 text-center">
              <div class="w-20 h-20 mx-auto bg-stone-50 border border-stone-100 flex items-center justify-center mb-4 group-hover:bg-amber-50 group-hover:border-amber-200 transition-all duration-300">
                <span class="text-4xl">{{ getCategoryIcon(category.slug) }}</span>
              </div>
              <h4 class="font-medium text-stone-700 group-hover:text-amber-700 transition-colors tracking-wider">{{ category.name }}</h4>
              <p class="text-xs text-stone-400 mt-2 tracking-wider">精選好貨</p>
            </div>
          </router-link>
        </div>
      </div>
    </section>

    <!-- 精選商品 -->
    <section class="py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-14">
          <div>
            <div class="flex items-center mb-4">
              <span class="w-8 h-px bg-amber-400"></span>
              <span class="mx-4 text-amber-600 text-sm tracking-[0.3em]">人氣推薦</span>
            </div>
            <h3 class="text-3xl md:text-4xl font-light text-stone-800 tracking-wider" style="font-family: 'Noto Serif TC', serif;">本 店 精 選</h3>
          </div>
          <router-link to="/products" class="mt-4 md:mt-0 text-amber-700 font-medium hover:text-amber-800 inline-flex items-center group tracking-wider">
            查看全部商品
            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </router-link>
        </div>
        <div v-if="loading" class="flex justify-center py-12">
          <div class="w-12 h-12 border-4 border-amber-200 border-t-amber-600 rounded-full animate-spin"></div>
        </div>
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <ProductCard v-for="product in featuredProducts" :key="product.id" :product="product" />
        </div>
      </div>
    </section>

    <!-- 橫幅廣告 - 日式風格 -->
    <section class="py-20 bg-stone-900 relative overflow-hidden">
      <!-- 日式紋樣背景 -->
      <div class="absolute inset-0 opacity-5" style="background-image: url('data:image/svg+xml,%3Csvg xmlns=%27http://www.w3.org/2000/svg%27 width=%2750%27 height=%2750%27%3E%3Ccircle cx=%2725%27 cy=%2725%27 r=%2720%27 fill=%27none%27 stroke=%27%23fff%27 stroke-width=%270.5%27/%3E%3Ccircle cx=%2725%27 cy=%2725%27 r=%2710%27 fill=%27none%27 stroke=%27%23fff%27 stroke-width=%270.5%27/%3E%3C/svg%3E');"></div>
      <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="inline-flex items-center mb-6">
          <span class="w-12 h-px bg-amber-500/50"></span>
          <span class="mx-4 text-amber-400/80 text-sm tracking-[0.3em]">期間限定</span>
          <span class="w-12 h-px bg-amber-500/50"></span>
        </div>
        <h2 class="text-3xl md:text-5xl font-light text-amber-50 mb-6 tracking-wider" style="font-family: 'Noto Serif TC', serif;">年 節 禮 盒</h2>
        <p class="text-amber-200/70 text-lg mb-10 tracking-wide">精選頂級食材・送禮自用兩相宜</p>
        <router-link to="/categories/gift-sets" class="inline-flex items-center border border-amber-500/50 text-amber-200 px-10 py-4 hover:bg-amber-500/10 hover:border-amber-400 transition-all duration-500 tracking-widest">
          <span>立 即 選 購</span>
        </router-link>
      </div>
    </section>

    <!-- 最新商品 -->
    <section class="py-20 bg-stone-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-14">
          <div>
            <h2 class="text-sm font-semibold text-amber-600 uppercase tracking-widest mb-3">NEW ARRIVALS</h2>
            <h3 class="text-3xl md:text-4xl font-bold text-stone-800">最新上架</h3>
          </div>
          <router-link to="/products" class="mt-4 md:mt-0 text-amber-700 font-medium hover:text-amber-800 inline-flex items-center group">
            查看更多
            <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
            </svg>
          </router-link>
        </div>
        <div v-if="loading" class="flex justify-center py-12">
          <div class="w-12 h-12 border-4 border-amber-200 border-t-amber-600 rounded-full animate-spin"></div>
        </div>
        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
          <ProductCard v-for="product in latestProducts" :key="product.id" :product="product" />
        </div>
      </div>
    </section>

    <!-- 品牌故事 -->
    <section class="py-24 bg-stone-900 relative overflow-hidden">
      <!-- 裝飾背景 -->
      <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-96 h-96 bg-amber-500 rounded-full filter blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-amber-600 rounded-full filter blur-3xl"></div>
      </div>
      
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <!-- 左側：品牌視覺 - 日式風格 -->
          <div class="relative">
            <div class="aspect-square max-w-md mx-auto">
              <!-- 外圈裝飾 - 和風邊框 -->
              <div class="absolute inset-0 border border-amber-500/20"></div>
              <div class="absolute inset-2 border border-amber-500/10"></div>
              
              <!-- 中央內容 -->
              <div class="absolute inset-8 bg-stone-800/90 backdrop-blur-sm flex flex-col items-center justify-center text-center p-8">
                <!-- 日式家紋風格 Logo -->
                <div class="relative mb-6">
                  <div class="w-24 h-24 border-2 border-amber-500/50 flex items-center justify-center" style="clip-path: polygon(50% 0%, 100% 25%, 100% 75%, 50% 100%, 0% 75%, 0% 25%);">
                    <span class="text-4xl font-bold text-amber-400" style="font-family: 'Noto Serif TC', serif;">建</span>
                  </div>
                </div>
                <div class="text-4xl font-light text-amber-100 tracking-[0.5em] mb-2" style="font-family: 'Noto Serif TC', serif;">OOOOO行</div>
                <div class="text-amber-300/60 text-xs tracking-[0.3em] mb-6">JIAN SHENG HANG</div>
                <div class="flex items-center justify-center mb-4">
                  <span class="w-8 h-px bg-amber-500/30"></span>
                  <span class="mx-3 text-amber-500 text-sm">◆</span>
                  <span class="w-8 h-px bg-amber-500/30"></span>
                </div>
                <div class="text-amber-200/50 text-xs tracking-widest">嘉義二通 · 昭和三十一年創業</div>
              </div>
            </div>
            
            <!-- 角落標籤 -->
            <div class="absolute top-4 right-4 bg-amber-600 text-amber-50 px-3 py-1 text-xs tracking-widest">
              三代傳承
            </div>
          </div>

          <!-- 右側：故事內容 - 日式排版 -->
          <div>
            <div class="flex items-center mb-8">
              <span class="w-8 h-px bg-amber-500/50"></span>
              <span class="mx-4 text-amber-400/80 text-sm tracking-[0.3em]">關於我們</span>
            </div>
            <h2 class="text-4xl md:text-5xl font-light text-white mb-8 leading-tight tracking-wider" style="font-family: 'Noto Serif TC', serif;">
              嘉義二通<br>
              <span class="text-amber-400">老街的味道</span>
            </h2>
            <div class="space-y-6 text-stone-300 leading-loose tracking-wide">
              <p>
                OOOOO行座落於嘉義市中正路——這條昔日被稱為「二通」的繁華老街。自民國 45 年創立至今，三代人守著這間小店，見證了老街的興衰與變遷。
              </p>
              <p>
                從阿公挑著扁擔沿街叫賣，到父親擴展店面引進日本干貝、北海道昆布，再到現在我們將這份堅持帶到網路上——不變的是對品質的執著。
              </p>
              <p class="text-amber-300/90 font-light border-l-2 border-amber-500/50 pl-6 italic" style="font-family: 'Noto Serif TC', serif;">
                「賣的不只是南北貨，是三代人的信譽。」
              </p>
            </div>

            <!-- 數據統計 - 日式風格 -->
            <div class="grid grid-cols-3 gap-6 mt-10 pt-10 border-t border-stone-700/50">
              <div class="text-center">
                <div class="text-3xl md:text-4xl font-light text-amber-400 mb-1" style="font-family: 'Noto Serif TC', serif;">六八</div>
                <div class="text-stone-500 text-xs tracking-widest">年歷史</div>
              </div>
              <div class="text-center">
                <div class="text-3xl md:text-4xl font-light text-amber-400 mb-1" style="font-family: 'Noto Serif TC', serif;">三</div>
                <div class="text-stone-500 text-xs tracking-widest">代傳承</div>
              </div>
              <div class="text-center">
                <div class="text-3xl md:text-4xl font-light text-amber-400 mb-1" style="font-family: 'Noto Serif TC', serif;">貳佰</div>
                <div class="text-stone-500 text-xs tracking-widest">嚴選商品</div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import api from '@/api';
import ProductCard from '@/components/ProductCard.vue';

// 預設幻燈片數據（當 API 無資料時使用）
const defaultSlides = [
  {
    id: 'default-1',
    bgClass: 'bg-gradient-to-br from-stone-900 via-stone-800 to-amber-950',
    text: '「自民國四十五年，我們只賣自己敢吃的好貨」'
  },
  {
    id: 'default-2',
    bgClass: 'bg-gradient-to-br from-amber-950 via-stone-900 to-stone-800',
    text: '「從阿公的扁擔，到三代人的堅持」'
  },
  {
    id: 'default-3',
    bgClass: 'bg-gradient-to-br from-stone-800 via-amber-950 to-stone-900',
    text: '「嘉義二通老街，飄香一甲子的南北貨」'
  },
  {
    id: 'default-4',
    bgClass: 'bg-gradient-to-br from-stone-900 via-amber-900 to-stone-800',
    text: '「烏魚子、干貝、香菇、燕窩——每一樣都是招牌」'
  }
];

// 幻燈片數據
const slides = ref(defaultSlides);

const currentSlide = ref(0);
let slideInterval = null;

const nextSlide = () => {
  currentSlide.value = (currentSlide.value + 1) % slides.value.length;
};

const prevSlide = () => {
  currentSlide.value = (currentSlide.value - 1 + slides.value.length) % slides.value.length;
};

const goToSlide = (index) => {
  currentSlide.value = index;
};

const startSlideshow = () => {
  slideInterval = setInterval(nextSlide, 5000);
};

const stopSlideshow = () => {
  if (slideInterval) {
    clearInterval(slideInterval);
  }
};

const featuredProducts = ref([]);
const latestProducts = ref([]);
const categories = ref([]);
const loading = ref(true);

const getCategoryIcon = (slug) => {
  const icons = {
    'dried-seafood': '🦪',
    'mushrooms': '🍄',
    'scallops': '🐚',
    'gift-sets': '🎁',
    'health-foods': '🌿',
  };
  return icons[slug] || '📦';
};

onMounted(async () => {
  startSlideshow();
  try {
    const [featuredRes, latestRes, categoriesRes, slidesRes] = await Promise.all([
      api.get('/products/featured'),
      api.get('/products/latest'),
      api.get('/categories'),
      api.get('/slides'),
    ]);
    featuredProducts.value = featuredRes.data.products;
    latestProducts.value = latestRes.data.products;
    categories.value = categoriesRes.data.categories;
    
    // 如果有幻燈片資料，使用 API 資料
    if (slidesRes.data.slides && slidesRes.data.slides.length > 0) {
      slides.value = slidesRes.data.slides;
    }
  } catch (error) {
    console.error('Error fetching data:', error);
  } finally {
    loading.value = false;
  }
});

onUnmounted(() => {
  stopSlideshow();
});
</script>

<style scoped>
/* 幻燈片淡入淡出效果 */
.fade-enter-active,
.fade-leave-active {
  transition: opacity 1.5s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

/* 文字向上滑動效果 */
.slide-up-enter-active,
.slide-up-leave-active {
  transition: all 0.8s ease;
}

.slide-up-enter-from {
  opacity: 0;
  transform: translateY(20px);
}

.slide-up-leave-to {
  opacity: 0;
  transform: translateY(-20px);
}
</style>