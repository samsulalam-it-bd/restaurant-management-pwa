import { ref, computed } from 'vue'
import i18n from '@/i18n'

const currentLang = ref(localStorage.getItem('app_lang') || 'ar')

export function useLanguage() {
  const t = (key) => {
    // Try to find in common first, then fall back to direct key
    const fullKey = key.includes('.') ? key : `common.${key}`
    return i18n.global.t(fullKey)
  }

  const setLang = (lang) => {
    currentLang.value = lang
    localStorage.setItem('app_lang', lang)
    i18n.global.locale.value = lang
    applyDirection(lang)
  }

  const applyDirection = (lang) => {
    const dir = lang === 'ar' ? 'rtl' : 'ltr'
    document.documentElement.dir = dir
    document.documentElement.lang = lang
    document.body.dir = dir
  }

  // Initialize once
  const init = () => {
    if (i18n.global.locale.value !== currentLang.value) {
      i18n.global.locale.value = currentLang.value
      applyDirection(currentLang.value)
    }
  }

  return { t, currentLang, setLang }
}
