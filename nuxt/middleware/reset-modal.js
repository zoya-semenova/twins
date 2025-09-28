import { RESET_MODAL } from '@/store/mutations'

export default function ({ store }) {
  store.commit(RESET_MODAL)
  if (process.client) {
    const body = document.querySelector('body')
    body.classList.remove('scroll-disable')
  }
}
