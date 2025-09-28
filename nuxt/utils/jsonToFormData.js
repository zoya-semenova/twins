const buildFormData = (formData, data, parentKey) => {
  if (data && typeof data === 'object' && !(data instanceof Date) && !(data instanceof File)) {
    Object.keys(data).forEach(key => {
      buildFormData(formData, data[key], parentKey ? `${parentKey}[${key}]` : key)
    })
    if (Array.isArray(data) && data.length === 0) {
      formData.append(parentKey, '')
    }
  } else {
    const value = data == null ? '' : data
    formData.append(parentKey, value)
  }
}

export const jsonToFormData = (data) => {
  const formData = new URLSearchParams()
  buildFormData(formData, data)
  return formData
}
