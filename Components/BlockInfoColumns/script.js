import { buildRefs } from '@/assets/scripts/helpers.js'
import { disableBodyScroll, enableBodyScroll } from 'body-scroll-lock'
import Swiper from 'swiper'
import { A11y, Navigation } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/a11y'
import 'swiper/css/navigation'

export default function (el) {
  const refs = buildRefs(el)

  if (!refs.lightbox) return

  let swiper = null

  const openLightbox = () => {
    refs.lightbox.showModal()
    disableBodyScroll(refs.lightbox)
    if (!swiper) {
      swiper = new Swiper(refs.lightboxSlider, {
        modules: [A11y, Navigation],
        a11y: {
          prevSlideMessage: 'Previous image',
          nextSlideMessage: 'Next image'
        },
        rewind: true,
        roundLengths: true,
        navigation: {
          nextEl: refs.lightboxNext,
          prevEl: refs.lightboxPrev
        }
      })
    }
  }

  const closeLightbox = () => {
    refs.lightbox.close()
    enableBodyScroll(refs.lightbox)
  }

  el.querySelectorAll('.js-open-gallery').forEach(trigger => {
    trigger.addEventListener('click', openLightbox)
  })

  refs.lightboxClose.addEventListener('click', closeLightbox)

  refs.lightbox.addEventListener('click', (e) => {
    if (e.target === refs.lightbox) closeLightbox()
  })

  // Unlock scroll if dialog is closed via Escape key
  refs.lightbox.addEventListener('close', () => enableBodyScroll(refs.lightbox))

  return () => {
    if (swiper) swiper.destroy()
    enableBodyScroll(refs.lightbox)
  }
}
