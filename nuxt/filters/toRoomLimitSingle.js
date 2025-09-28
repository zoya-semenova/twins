export const toRoomLimitSingle = (value, short) => {
  return short ? value !== '0' ? `${value}-к` : 'Студия' : value !== '0' ? `${value}-комн.` : 'Студия'
}
