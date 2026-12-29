<template>
  <form class="form" @submit.prevent="createPost">
    <input v-model="form.title" placeholder="タイトル" required />
    <textarea v-model="form.content" placeholder="本文" required></textarea>
    <button type="submit">投稿する</button>
    <p v-if="failed">投稿できませんでした</p>
  </form>
</template>

<script setup>
import { ref } from 'vue'
import axios from 'axios'

const emit = defineEmits(['created'])
const form = ref({ title: '', content: '' })
const failed = ref(false)

async function createPost() {
  failed.value = false
  try {
    const response = await axios.post('http://localhost:80/api/posts', form.value)
    emit('created', response.data.data)
    form.value = { title: '', content: '' }
  } catch (e) {
    failed.value = true
    console.error('登録失敗:', e.response?.data)
  }
}
</script>

<style scoped>
.form {
  display: grid;
  gap: 8px;
  margin-bottom: 20px;
}

.form input,
.form textarea,
.form button {
  padding: 10px;
  font: inherit;
}
</style>
