// The pages of this package: the reference of its classes, read from src/ (the same as every package), and the pages of
// the components, written by hand in docs/data/components/<family>/<component>.md. They are written in their own
// folders, with links between them (./input.md, ../utility/script.md), which become the links of the site here.
import { existsSync, readdirSync, readFileSync, statSync } from 'node:fs'
import { join, posix } from 'node:path'
import { apiPages } from './api.mjs'

// The Markdown files of a folder, with their path from it.
const walk = (dir, base = '') =>
  readdirSync(dir).flatMap((name) => {
    const path = join(dir, name)
    const relative = base ? `${base}/${name}` : name

    return statSync(path).isDirectory()
      ? walk(path, relative)
      : name.endsWith('.md')
        ? [relative]
        : []
  })

// The address that a page has on the site, from its path in the site: the folder of the page, with a closing slash.
const address = (page) =>
  page === 'index.md'
    ? ''
    : page.endsWith('/index.md')
      ? page.slice(0, -'index.md'.length)
      : `${page.slice(0, -'.md'.length)}/`

// The components are written as if the home page and the families were side by side: that is where their links point.
const site = (virtual) => (virtual === 'index.md' ? virtual : `components/${virtual}`)

// A link from a page to another page of the components, as it is on the site.
const links = (text, virtual) =>
  text.replace(/\]\(((?:\.\.?\/)[^)\s#]*\.md)(#[^)\s]*)?\)/g, (_, target, hash) => {
    const resolved = posix.normalize(posix.join(posix.dirname(virtual), target))
    const from = address(site(virtual))
    const to = address(site(resolved))
    const relative = posix.relative(from, to) || '.'

    return `](${relative}/${hash ?? ''})`.replace('.//', './')
  })

// The first sentence of the lead of a page, for its description.
const describe = (text) => {
  const lead = /^>\s*(.+)$/m.exec(text) ?? /^(?!#|\||-|\s|<|`|---)(.+)$/m.exec(text)
  const sentence = (lead?.[1] ?? '').replace(/[`*_]/g, '').replace(/\[([^\]]+)\]\([^)]*\)/g, '$1')

  return (/^(.+?\.)(\s|$)/.exec(sentence)?.[1] ?? sentence).trim()
}

const componentPage = (source, virtual, banner) => {
  const body = source.replace(/^---\n[\s\S]*?\n---\n/, '')
  const heading = /^#\s+(.+)$/m.exec(body)
  const title = (heading?.[1] ?? virtual).replace(/[`]/g, '').trim()
  const text = links(body.replace(/^#\s+.+\n+/m, ''), virtual)
  const index = virtual.endsWith('index.md')

  return [
    '---',
    `title: ${JSON.stringify(title)}`,
    `description: ${JSON.stringify(describe(text))}`,
    ...(index && 'index.md' !== virtual ? ['sidebar:', '  order: 0'] : []),
    ...(banner ? [banner.trimEnd()] : []),
    '---',
    '',
    text.trimStart(),
  ].join('\n')
}

export default async ({ root, dataDir, site: info, banner }) => {
  const pages = new Map()
  const blob = info.version === 'next' ? 'main' : info.version

  for (const [path, text] of apiPages({
    root,
    repository: info.repository,
    blob,
    dataDir,
  })) {
    pages.set(path, banner ? text.replace('---\n', `---\n${banner}`) : text)
  }

  const components = join(dataDir, 'components')
  let count = 0

  if (existsSync(components)) {
    for (const file of walk(components)) {
      pages.set(
        site(file),
        componentPage(readFileSync(join(components, file), 'utf8'), file, banner),
      )
      count += 1
    }
  }

  // The home page links to the families: its links are the ones of the components.
  const home = join(dataDir, 'index.md')

  if (existsSync(home)) {
    pages.set('index.md', componentPage(readFileSync(home, 'utf8'), 'index.md', banner))
  }

  return {
    pages,
    note: `${pages.size - count} pages of reference, ${count} of components`,
  }
}
