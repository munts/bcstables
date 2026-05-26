import { buildRefs, getJSON } from '@/assets/scripts/helpers.js'
import Swiper from 'swiper'
import { Autoplay, A11y, Navigation, Thumbs } from 'swiper/modules'
import 'swiper/css'
import 'swiper/css/autoplay'
import 'swiper/css/a11y'
import 'swiper/css/navigation'
import 'swiper/css/thumbs'

export default function (el) {
  const refs = buildRefs(el)
  const data = getJSON(el)

  const swipers = initSliders(refs, data)

  return () => swipers.forEach(swiper => swiper.destroy())
}

function initSliders (refs, data) {
  const { options } = data

  const swiperSliderThumb = new Swiper(refs.sliderThumb, {
    modules: [A11y],
    a11y: options.a11y,
    roundLengths: true,
    spaceBetween: 10,
    slidesPerView: 'auto',
    freeMode: true,
    watchSlidesProgress: true
  })

  const swiperSliderMain = new Swiper(refs.sliderMain, {
    modules: [Navigation, A11y, Autoplay, Thumbs],
    roundLengths: true,
    navigation: {
      nextEl: refs.next,
      prevEl: refs.prev
    },
    a11y: options.a11y,
    thumbs: {
      swiper: swiperSliderThumb
    }
  })

  return [swiperSliderMain, swiperSliderThumb]
}
