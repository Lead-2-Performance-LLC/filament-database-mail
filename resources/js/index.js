const defaultScriptUrl = 'https://editor.unlayer.com/embed.js'

export default function initUnlayer({id, projectId, locale, state, metaState, mergeTags}) {
    return {
        state,
        metaState,
        mergeTags,

        init() {
            const self = this

            loadScript(() => {
                unlayer.init({
                    id: id,
                    projectId: projectId,
                    locale: locale,
                    displayMode: 'email',
                    features: {
                        textEditor: {
                            tables: true,
                        },
                    },
                })

                unlayer.setMergeTags(JSON.parse(JSON.stringify(self.mergeTags !== undefined ? self.mergeTags : {})))

                let internalUpdate = false
                let boot = true

                unlayer.addEventListener('design:updated', () => {
                    unlayer.exportHtml(data => {
                        if (!boot) {
                            internalUpdate = true
                        }

                        if (self.state) {
                            self.state = boot ? self.state : data.html
                        } else {
                            self.state = data.html || ''
                        }

                        if (self.metaState) {
                            self.metaState = boot ? JSON.parse(JSON.stringify(self.metaState)) : JSON.parse(JSON.stringify(data.design))
                        } else {
                            self.metaState = JSON.parse(JSON.stringify(data.design || {}))
                        }

                        boot = false
                    })
                })

                self.$watch('metaState', value => {
                    if (!internalUpdate) {
                        let design = JSON.parse(JSON.stringify(value !== undefined ? value : {}))
                        if (design && typeof design === 'object') {
                            unlayer.loadDesign(design)
                        } else {
                            unlayer.loadBlank()
                        }

                        boot = false
                        unlayer.exportHtml(data => {
                            internalUpdate = true
                            if (self.state) {
                                self.state = data.html
                            }
                            if (self.metaState) {
                                self.metaState = JSON.parse(JSON.stringify(data.design))
                            }
                            boot = false
                        })
                    }
                    internalUpdate = false
                })

                self.$watch('mergeTags', value => {
                    unlayer.setMergeTags(JSON.parse(JSON.stringify(value !== undefined ? value : {})))
                })
            })
        },
    }
}

export const loadScript = (callback, scriptUrl = defaultScriptUrl) => {
    if (isScriptInjected(scriptUrl)) {
        return callback()
    }

    const embedScript = document.createElement('script')
    embedScript.setAttribute('src', scriptUrl)
    embedScript.onload = () => {
        callback()
    }

    document.head.appendChild(embedScript)
}

const isScriptInjected = (scriptUrl) => {
    document.querySelectorAll('script')
        .forEach((script) => {
            if (script.src.includes(scriptUrl)) {
                return true
            }
        })
    return false
}

document.addEventListener('DOMContentLoaded', () => {
    if (typeof Alpine !== 'undefined') {
        Alpine.data('initUnlayer', initUnlayer)
    }
})
