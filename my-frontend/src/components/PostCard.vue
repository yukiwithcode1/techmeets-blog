<template>
  <div class="card">
    <h3>{{ post.title }}</h3>
    <p class="writer">投稿者:{{ post.user.name ?? '名前なし' }}</p>
    <p class="writer">投稿日時:{{ postedAt }}</p>
    <p>{{ post.content }}</p>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({ post: Object })

// API の日時を、見ている人の国の時刻に直して読みやすくする
const postedAt = computed(() => {
  if (!props.post.created_at) return '日時なし'
  return new Date(props.post.created_at).toLocaleString('ja-JP', {
    dateStyle: 'long',
    timeStyle: 'short',
  })
})
</script>

<style scoped>
.card {
  border: 1px solid #42b883;
  border-radius: 10px;
  padding: 12px 16px;
  margin-bottom: 12px;
}

.writer {
  color: gray;
  font-size: 0.9rem;
}
</style>
