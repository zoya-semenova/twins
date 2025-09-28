export const parseMeta = meta => {
  const parser = new DOMParser()
  const metaDoc = parser.parseFromString(meta, 'text/html')
  const tags = metaDoc.querySelectorAll('title, meta, link, script')
  return [...tags]
}
