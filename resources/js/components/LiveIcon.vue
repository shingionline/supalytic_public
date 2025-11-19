<template>
<div class="live-container mt-2 mb-2">
          <div class="live-indicator">
  <span class="dot"></span>
  <span class="text">Recent visitors</span>
</div>
</div>
</template>

<style scoped>
.live-container {
  display: flex;
  justify-content: center;
  align-items: center;
  width: fit-content;
  margin: 0 auto;
  background: #fff;
  border-radius: 4px;
  padding: 0 5px;
}

.live-container:hover{
  cursor: pointer;
}

.live-indicator {
  display: flex;
  align-items: center;
  font-size: 13px;
  color: #000;
}

.dot {
  height: 12px;
  width: 12px;
  background-color: #04b407;
  border-radius: 50%;
  margin-right: 6px;
  animation: pulse 5s infinite;
}

@keyframes pulse {
  0% { transform: scale(0.8); }
  50% { transform: scale(1.0); }
  100% { transform: scale(0.8); }
}
</style>