// Editor visual das subsecções. O servidor volta a limpar tudo o que daqui sai.
const LADO_MAXIMO = 1600;
const PNG_MAXIMO = 2_000_000;
const TEXTO_MAXIMO = 19_000_000;
const PERMITIDAS = { P: 'p', DIV: 'p', H1: 'h2', H2: 'h2', H3: 'h3', H4: 'h3', H5: 'h3', H6: 'h3', UL: 'ul', OL: 'ol', LI: 'li', BLOCKQUOTE: 'blockquote', B: 'strong', STRONG: 'strong', I: 'em', EM: 'em', U: 'u', BR: 'br', TR: 'p' };
const IGNORADAS = ['SCRIPT', 'STYLE', 'IFRAME', 'OBJECT', 'SVG', 'TEMPLATE', 'TITLE', 'META', 'LINK', 'IMG'];

const escapar = (texto) => texto.replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' })[c]);

// Reduz a imagem e retira os dados da fotografia (local, câmara).
async function reduzir(ficheiro) {
    const imagem = await createImageBitmap(ficheiro);
    const escala = Math.min(1, LADO_MAXIMO / Math.max(imagem.width, imagem.height));
    const tela = document.createElement('canvas');
    tela.width = Math.max(1, Math.round(imagem.width * escala));
    tela.height = Math.max(1, Math.round(imagem.height * escala));
    const contexto = tela.getContext('2d');

    if (ficheiro.type !== 'image/jpeg') {
        contexto.drawImage(imagem, 0, 0, tela.width, tela.height);
        const png = tela.toDataURL('image/png');
        if (png.length <= PNG_MAXIMO) return png;
    }
    contexto.fillStyle = '#fff';
    contexto.fillRect(0, 0, tela.width, tela.height);
    contexto.drawImage(imagem, 0, 0, tela.width, tela.height);

    return tela.toDataURL('image/jpeg', 0.85);
}

// Aproveita a estrutura do que é colado (Word, páginas), sem cores nem tamanhos.
function limparColado(html) {
    const percorrer = (no) => {
        if (no.nodeType === Node.TEXT_NODE) return escapar(no.data.replace(/\s+/g, ' '));
        if (no.nodeType !== Node.ELEMENT_NODE || IGNORADAS.includes(no.tagName.toUpperCase())) return '';
        const dentro = [...no.childNodes].map(percorrer).join('');
        if (no.tagName === 'A' && /^(https?:|mailto:)/i.test(no.getAttribute('href') ?? '')) return `<a href="${escapar(no.getAttribute('href'))}">${dentro}</a>`;
        const nome = PERMITIDAS[no.tagName];
        if (nome === 'br') return '<br>';

        return nome && dentro.trim() ? `<${nome}>${dentro}</${nome}>` : dentro;
    };

    return percorrer(new DOMParser().parseFromString(html, 'text/html').body);
}

function iniciar(editor) {
    const area = editor.querySelector('[data-area]');
    const campo = editor.querySelector('textarea');
    const ficheiro = editor.querySelector('[data-ficheiro]');
    const aviso = editor.querySelector('[data-aviso]');
    const botoes = [...editor.querySelectorAll('[data-comando]')];
    let selecao = null;
    let alterado = false;

    const executar = (comando, valor = null) => document.execCommand(comando, false, valor);
    const avisar = (texto) => { aviso.textContent = texto; aviso.hidden = !texto; };
    const sincronizar = () => { campo.value = `<div>${area.innerHTML}</div>`; alterado = true; };
    const blocoAtual = () => String(document.queryCommandValue('formatBlock')).toLowerCase();
    const emCitacao = () => {
        const no = document.getSelection()?.anchorNode;
        return !!(no?.nodeType === Node.ELEMENT_NODE ? no : no?.parentElement)?.closest('blockquote');
    };
    const guardarSelecao = () => {
        const s = document.getSelection();
        if (s.rangeCount && area.contains(s.anchorNode)) selecao = s.getRangeAt(0).cloneRange();
    };
    const reporSelecao = () => {
        area.focus();
        if (!selecao) return;
        const s = document.getSelection();
        s.removeAllRanges();
        s.addRange(selecao);
    };
    const atualizarBotoes = () => botoes.forEach((botao) => {
        const { comando, valor } = botao.dataset;
        if (comando === 'formatBlock') botao.ariaPressed = valor === 'blockquote' ? emCitacao() : blocoAtual() === valor;
        else if (['bold', 'italic', 'underline', 'insertUnorderedList', 'insertOrderedList'].includes(comando)) botao.ariaPressed = document.queryCommandState(comando);
    });

    async function inserirImagens(ficheiros) {
        avisar('');
        for (const f of ficheiros) {
            try {
                const origem = await reduzir(f);
                reporSelecao();
                executar('insertHTML', `<img src="${origem}" alt="${escapar(f.name.replace(/\.[^.]+$/, ''))}">`);
                guardarSelecao();
            } catch {
                avisar(`Não foi possível abrir "${f.name}" como imagem.`);
            }
        }
        sincronizar();
    }

    function inserirLigacao() {
        const resposta = window.prompt('Endereço da ligação (por exemplo, https://exemplo.pt):', 'https://')?.trim();
        if (!resposta || resposta === 'https://') return;
        const destino = /^(https?:\/\/|mailto:|tel:|\/)/i.test(resposta) ? resposta : resposta.includes('@') ? `mailto:${resposta}` : `https://${resposta}`;
        reporSelecao();
        if (document.getSelection().isCollapsed) executar('insertHTML', `<a href="${escapar(destino)}">${escapar(resposta)}</a>`);
        else executar('createLink', destino);
    }

    editor.querySelector('[role=toolbar]').addEventListener('mousedown', (e) => { if (e.target.closest('button')) e.preventDefault(); });
    botoes.forEach((botao) => botao.addEventListener('click', () => {
        const { comando, valor } = botao.dataset;
        reporSelecao();
        if (comando === 'imagem') return ficheiro.click();
        if (comando === 'ligacao') inserirLigacao();
        else if (comando === 'formatBlock') executar(...(valor === 'blockquote' && emCitacao() ? ['outdent'] : ['formatBlock', `<${valor}>`]));
        else if (comando === 'removeFormat') { executar('removeFormat'); executar('unlink'); }
        else executar(comando);
        sincronizar();
        atualizarBotoes();
    }));

    ficheiro.addEventListener('change', () => { inserirImagens([...ficheiro.files]); ficheiro.value = ''; });
    area.addEventListener('focus', () => { executar('defaultParagraphSeparator', 'p'); executar('styleWithCSS', false); });
    area.addEventListener('input', sincronizar);
    area.addEventListener('paste', (e) => {
        const imagens = [...e.clipboardData.files].filter((f) => f.type.startsWith('image/'));
        const html = e.clipboardData.getData('text/html');
        e.preventDefault();
        guardarSelecao();
        if (html && !(imagens.length && !limparColado(html).trim())) executar('insertHTML', limparColado(html));
        else if (imagens.length) inserirImagens(imagens);
        else executar('insertText', e.clipboardData.getData('text/plain'));
    });
    area.addEventListener('drop', (e) => {
        const imagens = [...e.dataTransfer.files].filter((f) => f.type.startsWith('image/'));
        if (!e.dataTransfer.files.length) return;
        e.preventDefault();
        inserirImagens(imagens);
    });
    document.addEventListener('selectionchange', () => {
        if (!area.contains(document.getSelection().anchorNode)) return;
        guardarSelecao();
        atualizarBotoes();
    });
    editor.closest('form').addEventListener('submit', (e) => {
        if (alterado) sincronizar();
        if (campo.value.length > TEXTO_MAXIMO) {
            e.preventDefault();
            avisar('As imagens novas são demasiado grandes no total. Guarda com menos imagens e acrescenta as outras depois.');
            return;
        }
        alterado = false;
    });
    window.addEventListener('beforeunload', (e) => { if (alterado) e.preventDefault(); });
}

document.querySelectorAll('[data-editor]').forEach(iniciar);
