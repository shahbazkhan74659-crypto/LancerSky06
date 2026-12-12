// Markdown for blog posts. `html: false` shows typed HTML as text, and markdown-it refuses
// unsafe link schemes such as `javascript:`, so the output is safe to bind with v-html.
import MarkdownIt from 'markdown-it'

const markdown = new MarkdownIt({ html: false, linkify: false, typographer: true })
const escape = markdown.utils.escapeHtml

// A remote image would send a request to another site, so only its text is shown.
markdown.renderer.rules.image = (tokens, index) => escape(tokens[index].content || 'Image')

markdown.renderer.rules.link_open = (tokens, index, options, env, self) => {
  tokens[index].attrSet('target', '_blank')
  tokens[index].attrSet('rel', 'noopener noreferrer')
  return self.renderToken(tokens, index, options)
}

// A code block has a bar with a Copy button. A word after the language (```js orderLink.js)
// names the block.
markdown.renderer.rules.fence = (tokens, index) => {
  const [language = '', ...rest] = tokens[index].info.trim().split(/\s+/)
  const name = rest.join(' ') || language || 'Code'
  return (
    `<div class="code-block"><div class="code-head"><span>${escape(name)}</span>` +
    `<button type="button" data-copy-code>Copy</button></div>` +
    `<pre><code>${escape(tokens[index].content)}</code></pre></div>\n`
  )
}

const slug = (text) =>
  text
    .toLowerCase()
    .replace(/[^a-z0-9]+/g, '-')
    .replace(/^-|-$/g, '')

/** The post body as HTML, with its level-2 headings ({ id, text }) for "On this page". */
export function renderMarkdown(source = '') {
  const env = {}
  const tokens = markdown.parse(source, env)
  const headings = []
  tokens.forEach((token, index) => {
    if (token.type !== 'heading_open' || token.tag !== 'h2') return
    const text = (tokens[index + 1].children ?? []).map((child) => child.content).join('')
    const id = `sec-${headings.length + 1}-${slug(text)}`
    token.attrSet('id', id)
    headings.push({ id, text })
  })
  return { html: markdown.renderer.render(tokens, markdown.options, env), headings }
}

/** The code of the block whose Copy button was clicked, or null for any other click. */
export function codeToCopy(event) {
  const button = event.target.closest('[data-copy-code]')
  return button ? button.closest('.code-block').querySelector('code').textContent : null
}

/** Words, characters and reading time (200 words a minute; 0 for an empty text). */
export function textStats(source = '') {
  const words = source.trim() ? source.trim().split(/\s+/).length : 0
  return { words, characters: source.length, minutes: words && Math.max(1, Math.round(words / 200)) }
}
