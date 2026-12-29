<template>
  <div class="card">
    <h3>{{ post.title }}</h3>
    <p class="writer">投稿者:{{ post.user.name ?? '名前なし' }}</p>
    <p>{{ post.content }}</p>
  </div>
</template>

<script setup>
defineProps({ post: Object })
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
