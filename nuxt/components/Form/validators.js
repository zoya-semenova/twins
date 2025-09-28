export const validatePhone = (val) => {
  const regex = /^(\+7)\s(\(((9|4|3)[0-9]{2}|(812))\))\s([0-9]{3})-([0-9]{2})-([0-9]{2})$/
  return val.match(regex)
}
