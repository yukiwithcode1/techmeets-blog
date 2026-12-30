// いいねボタン:ページを開き直さずに数を変えて、花火を出す
document.querySelectorAll('.js-like').forEach((form) => {
  const button = form.querySelector('button')
  const heart = form.querySelector('.js-heart')
  const count = form.querySelector('.js-count')

  form.addEventListener('submit', async (event) => {
    event.preventDefault() // ページの開き直しを止める
    button.disabled = true // 2回押しを防ぐ

    try {
      const response = await fetch(form.action, {
        method: 'POST',
        headers: { Accept: 'application/json' },
        body: new FormData(form),
      })

      if (response.status === 401) {
        location.href = '/login'
        return
      }
      if (!response.ok) throw new Error()

      const result = await response.json()
      heart.textContent = result.liked ? '♥' : '♡'
      count.textContent = 'いいね ' + result.count
      if (result.liked) fireworks(button, heart)
    } catch {
      alert('いいねできませんでした。ページを開き直してください。')
    } finally {
      button.disabled = false
    }
  })
})

// 花火:♥ と ✦ を14個、まわりに飛ばす
function fireworks(button, heart) {
  if (matchMedia('(prefers-reduced-motion: reduce)').matches) return

  heart.animate(
    [{ transform: 'scale(1)' }, { transform: 'scale(1.6)' }, { transform: 'scale(1)' }],
    { duration: 400 },
  )

  for (let i = 0; i < 14; i++) {
    const angle = (i / 14) * Math.PI * 2
    const x = Math.cos(angle) * 90
    const y = Math.sin(angle) * 60
    const spark = document.createElement('span')
    spark.textContent = i % 2 ? '♥' : '✦'
    spark.style.cssText =
      'position:absolute;left:50%;top:50%;color:#dc3545;pointer-events:none;opacity:0'
    button.append(spark)
    spark.animate(
      [
        { transform: 'translate(-50%, -50%)', opacity: 1 },
        { transform: `translate(calc(-50% + ${x}px), calc(-50% + ${y}px))`, opacity: 0 },
      ],
      { duration: 800, easing: 'ease-out' },
    ).onfinish = () => spark.remove()
  }
}
