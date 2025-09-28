import VueAwesomeSwiper from 'vue-awesome-swiper'
import Vue from 'vue'
import { pcgAlert } from '@phoenix-cg/pcg-alert'
import { projectName, projectProdDomain } from '@/conf.env.mjs'

Vue.use(VueAwesomeSwiper)
Vue.use(pcgAlert, { domain: projectProdDomain, name: projectName })
