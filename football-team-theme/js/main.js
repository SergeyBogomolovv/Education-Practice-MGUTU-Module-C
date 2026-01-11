// Slider functionality
let currentSlideIndex = 0
const slides = document.querySelectorAll('.slide')
const dots = document.querySelectorAll('.slider-dot')
const totalSlides = slides.length

function showSlide(index) {
  if (index >= totalSlides) {
    currentSlideIndex = 0
  } else if (index < 0) {
    currentSlideIndex = totalSlides - 1
  } else {
    currentSlideIndex = index
  }

  const offset = -currentSlideIndex * 33.333
  document.getElementById('slider').style.transform = `translateX(${offset}%)`

  // Update dots
  dots.forEach((dot, i) => {
    if (i === currentSlideIndex) {
      dot.classList.add('active')
    } else {
      dot.classList.remove('active')
    }
  })
}

function changeSlide(direction) {
  showSlide(currentSlideIndex + direction)
}

function currentSlide(index) {
  showSlide(index - 1)
}

// Auto-slide
setInterval(() => {
  changeSlide(1)
}, 5000)

// Initialize slider
if (slides.length > 0) {
  showSlide(0)
}
