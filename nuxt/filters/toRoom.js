export const toRoom = (value, short, chess) => {
  let room = ''
  if (short) {
    room = value !== '0' ? `${value}-к` : chess ? 'Ст' : 'Студия'
  } else {
    room = value !== '0' ? `${value}-к квартира` : 'Студия'
  }
  return room
}
