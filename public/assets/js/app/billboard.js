const backgroud_select = document.querySelector('#background-color-select')
const character = document.querySelector('.character-count')
const FRONTEND_BG = '#104C7C'

let max_character = 1200
let main_content = ''
let billboardQuill = null

function applyEditorPreviewBackground() {
    const bg = FRONTEND_BG
    const root = document.querySelector('.billboard-quill')
    const background_editor = document.querySelector('.billboard-quill .ql-editor')
    // After Quill init, .billboard-quill itself becomes .ql-container
    const container = document.querySelector('.billboard-quill.ql-container')
        || document.querySelector('.billboard-quill .ql-container')

    if (root) root.style.background = bg
    if (background_editor) {
        background_editor.style.setProperty('background', bg, 'important')
        background_editor.style.setProperty('background-color', bg, 'important')
        background_editor.style.color = '#ffffff'
    }
    if (container) {
        container.style.setProperty('background', bg, 'important')
        container.style.setProperty('background-color', bg, 'important')
    }
    if (backgroud_select) backgroud_select.value = bg
}

if (backgroud_select) {
    updateCharactorlength(max_character)
    backgroud_select.value = FRONTEND_BG
}

const isactives = document.querySelectorAll('.billboard-isactive')
if (isactives) {
    isactives.forEach((item) => {
        item.addEventListener('change', async (e) => {
            let response = await fetch(`/ajax/media/billboard/status/${e.target.value}`)
            let res = await response.json()

            if (res['result']) $.SOW.core.toast.show('success', '', `${res['msg']}`, 'top-right', 0, true);
            else $.SOW.core.toast.show('danger', '', `${res['msg']}.`, 'top-right', 0, true);
        })
    })
}

function updateCharactorlength(character_length) {
    if (character) character.innerHTML = character_length
}

function counterWord() {
    const ql_editor = document.querySelector('.ql-editor')
    if (!ql_editor) return

    let character_less = max_character - ql_editor.innerText.trim().length

    if (character_less >= 0) {
        main_content = ql_editor.innerHTML
        updateCharactorlength(character_less)
    } else {
        ql_editor.innerHTML = main_content
        updateCharactorlength(0)
        syncBillboardTextarea()
    }
}

function syncBillboardTextarea() {
    const editorEl = document.querySelector('.billboard-quill')
    if (!editorEl) return

    const name = editorEl.getAttribute('data-textarea-name') || 'description'
    let textarea = document.getElementById('tx_' + name)
    if (!textarea) {
        textarea = document.createElement('textarea')
        textarea.id = 'tx_' + name
        textarea.name = name
        textarea.className = 'hide hide-force'
        editorEl.insertAdjacentElement('afterend', textarea)
    }

    textarea.value = editorEl.querySelector('.ql-editor')?.innerHTML || ''
}

function loadScriptOnce(src) {
    return new Promise((resolve, reject) => {
        if (document.querySelector(`script[src="${src}"]`)) {
            resolve()
            return
        }

        const script = document.createElement('script')
        script.src = src
        script.onload = () => resolve()
        script.onerror = () => reject(new Error('Failed to load ' + src))
        document.head.appendChild(script)
    })
}

function registerQuillFormats() {
    const Size = Quill.import('attributors/style/size')
    Size.whitelist = ['12px', '14px', '16px', '18px', '20px', '24px', '32px', '48px']
    Quill.register(Size, true)

    const Align = Quill.import('attributors/style/align')
    Quill.register(Align, true)
}

function createImageToolbar(img) {
    document.querySelectorAll('.billboard-image-toolbar').forEach((el) => el.remove())

    const toolbar = document.createElement('div')
    toolbar.className = 'billboard-image-toolbar'
    toolbar.innerHTML = `
        <button type="button" data-width="25">25%</button>
        <button type="button" data-width="50">50%</button>
        <button type="button" data-width="75">75%</button>
        <button type="button" data-width="100">100%</button>
        <span class="sep"></span>
        <button type="button" data-align="left">Left</button>
        <button type="button" data-align="center">Center</button>
        <button type="button" data-align="right">Right</button>
        <button type="button" data-align="none">Clear</button>
    `

    const rect = img.getBoundingClientRect()
    toolbar.style.top = (window.scrollY + rect.top - 42) + 'px'
    toolbar.style.left = Math.max(12, window.scrollX + rect.left) + 'px'
    document.body.appendChild(toolbar)

    toolbar.addEventListener('click', (event) => {
        const btn = event.target.closest('button')
        if (!btn) return

        if (btn.dataset.width) {
            img.style.width = btn.dataset.width + '%'
            img.style.height = 'auto'
            img.setAttribute('width', btn.dataset.width + '%')
        }

        if (btn.dataset.align) {
            img.classList.remove('ql-img-left', 'ql-img-center', 'ql-img-right')
            img.style.display = ''
            img.style.float = ''
            img.style.margin = ''

            if (btn.dataset.align === 'left') {
                img.classList.add('ql-img-left')
                img.style.float = 'left'
                img.style.margin = '0 1rem 0.75rem 0'
            } else if (btn.dataset.align === 'right') {
                img.classList.add('ql-img-right')
                img.style.float = 'right'
                img.style.margin = '0 0 0.75rem 1rem'
            } else if (btn.dataset.align === 'center') {
                img.classList.add('ql-img-center')
                img.style.display = 'block'
                img.style.float = 'none'
                img.style.margin = '0.75rem auto'
            }
        }

        syncBillboardTextarea()
        counterWord()
    })
}

function enableImageControls(quill) {
    quill.root.addEventListener('click', (event) => {
        if (event.target && event.target.tagName === 'IMG') {
            event.target.style.cursor = 'nwse-resize'
            event.target.style.maxWidth = '100%'
            createImageToolbar(event.target)
        } else {
            document.querySelectorAll('.billboard-image-toolbar').forEach((el) => el.remove())
        }
    })

    // Drag-resize from bottom-right corner feel via mouse
    let resizing = null
    let startX = 0
    let startWidth = 0

    quill.root.addEventListener('mousedown', (event) => {
        if (!(event.target && event.target.tagName === 'IMG')) return
        const img = event.target
        const bounds = img.getBoundingClientRect()
        const nearCorner = event.clientX > bounds.right - 16 && event.clientY > bounds.bottom - 16
        if (!nearCorner) return

        event.preventDefault()
        resizing = img
        startX = event.clientX
        startWidth = img.getBoundingClientRect().width
        document.body.classList.add('billboard-resizing-image')
    })

    document.addEventListener('mousemove', (event) => {
        if (!resizing) return
        const delta = event.clientX - startX
        const parentWidth = resizing.parentElement?.clientWidth || resizing.closest('.ql-editor')?.clientWidth || startWidth
        const nextWidth = Math.max(40, Math.min(parentWidth, startWidth + delta))
        const percent = Math.round((nextWidth / parentWidth) * 100)
        resizing.style.width = percent + '%'
        resizing.style.height = 'auto'
        resizing.setAttribute('width', percent + '%')
    })

    document.addEventListener('mouseup', () => {
        if (!resizing) return
        resizing = null
        document.body.classList.remove('billboard-resizing-image')
        syncBillboardTextarea()
        counterWord()
    })
}

async function initBillboardQuill() {
    const editorEl = document.querySelector('.billboard-quill')
    if (!editorEl) return

    if (typeof Quill !== 'function') {
        await loadScriptOnce('/assets/js/vendor.quilleditor.js')
    }

    registerQuillFormats()

    const initialHtml = editorEl.innerHTML
    editorEl.innerHTML = ''

    billboardQuill = new Quill(editorEl, {
        theme: 'snow',
        placeholder: 'Content here...',
        modules: {
            toolbar: [
                [{ header: [1, 2, 3, 4, 5, 6, false] }],
                [{ size: ['12px', '14px', '16px', '18px', '20px', '24px', '32px', '48px'] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ color: [] }, { background: [] }],
                [{ align: [] }],
                [{ list: 'ordered' }, { list: 'bullet' }],
                ['blockquote', 'link', 'image'],
                ['clean']
            ]
        }
    })

    if (initialHtml && initialHtml.trim() !== '') {
        billboardQuill.root.innerHTML = initialHtml
    }

    syncBillboardTextarea()
    enableImageControls(billboardQuill)

    billboardQuill.on('text-change', () => {
        syncBillboardTextarea()
        counterWord()
    })

    applyEditorPreviewBackground()

    const used = billboardQuill.root.innerText.trim().length
    updateCharactorlength(Math.max(0, max_character - used))
    main_content = billboardQuill.root.innerHTML
}

document.addEventListener('click', (event) => {
    if (!event.target.closest('.billboard-image-toolbar') && event.target.tagName !== 'IMG') {
        document.querySelectorAll('.billboard-image-toolbar').forEach((el) => el.remove())
    }
})

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initBillboardQuill)
} else {
    initBillboardQuill()
}
