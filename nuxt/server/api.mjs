import axios from 'axios'
import File from 'file-class'
import {
  backendTestServer,
  backendMockServer,
  usePostmanMock
} from '../conf.env.mjs'
import { server } from './backend.mjs'
console.log(usePostmanMock)

const checkUrlValidity = url => url.slice(-1) !== '/'

if (!checkUrlValidity(backendTestServer) || !checkUrlValidity(backendMockServer)) {
  throw new Error('Invalid url in conf.env, remove slash at the end')
}

const buildEnv = process.env.BUILD
const backendURL = process.env.CONTENT_URL || backendTestServer

const buildFormData = (formData, data, parentKey) => {
  if (data && typeof data === 'object' && !(data instanceof Date) && !(data instanceof File)) {
    Object.keys(data).forEach(key => {
      buildFormData(formData, data[key], parentKey ? `${parentKey}[${key}]` : key)
    })
    if (Array.isArray(data) && data.length === 0) {
      formData.set(parentKey, '')
    }
  } else {
    const value = data == null ? '' : data
    formData.set(parentKey, value)
  }
}

const jsonToFormData = (data) => {
  const formData = new URLSearchParams()
  buildFormData(formData, data)
  return formData
}

server.use(async (req, res) => {
  if (req.accepts('json')) {
    let url = backendURL + req.url
    const reqMethod = req.method.toLowerCase()
    let payload = {}
    const config = {
      headers: {
        'User-Agent': req.headers['user-agent']
      }
    }
    if (reqMethod === 'post') {
      payload = jsonToFormData(req.body)
    }
   // try {
      if (req.query.postman && !buildEnv) {
        throw new Error('Use postman')
      }
     // const { data } = await axios[reqMethod](url, payload, config)
     // res.send(data)
   // } catch (error) {
      if (usePostmanMock) {
      //  console.log(error.message, `нет маршрута ${req.url} на ${backendTestServer}. Проверяем на MOCK`)
        url = backendMockServer + req.url
        axios[reqMethod](url, req.body).then((resp) => {
          //console.log(resp)
          res.send(resp.data)
        }).catch((error) => {
          /* Отображается в терминале */
          const msg = `[TEST] нет маршрута ${req.url} на ${backendMockServer}
          Добавьте новый или измените этот маршрут`
          console.log(error.message, msg)
          res.send(msg)
        })
      } else {
        res.status(error.response.status)
        res.send(error.response.data)
      }
  //  }
  }
})
