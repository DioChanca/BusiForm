import './editor';

// Fecha o menu dos departamentos ao clicar fora ou com Escape.
const fecharMenus = (exceto) => document.querySelectorAll('[data-menus] details[open]').forEach((menu) => {
    if (menu !== exceto) menu.open = false;
});

document.addEventListener('click', (evento) => fecharMenus(evento.target.closest('[data-menus] details')));
document.addEventListener('keydown', (evento) => {
    if (evento.key === 'Escape') {
        document.querySelector('[data-menus] details[open] > summary')?.focus();
        fecharMenus();
    }
});

// Mostra uma parte do formulário só quando outro campo tem o valor indicado ("campo=valor").
const atualizarFormulario = (formulario) => {
    formulario.querySelectorAll('[data-visivel-se]').forEach((parte) => {
        const [campo, valor] = parte.dataset.visivelSe.split('=');
        parte.hidden = formulario.elements[campo]?.value !== valor;
    });
    // Os campos escondidos não são enviados nem obrigatórios.
    formulario.querySelectorAll('[data-visivel-se] :is(input, select, textarea)').forEach((campo) => {
        campo.disabled = campo.closest('[data-visivel-se][hidden]') !== null;
    });
};
document.querySelectorAll('form:has([data-visivel-se])').forEach((formulario) => {
    formulario.addEventListener('change', () => atualizarFormulario(formulario));
    atualizarFormulario(formulario);
});

// Pessoas do equipamento: só as do departamento escolhido, e só uma nos tipos "de uma pessoa".
document.querySelectorAll('[data-uma-pessoa]').forEach((grupo) => {
    const { tipo_equipamento_id: tipo, departamento_id: departamento, todo_departamento: todo } = grupo.closest('form').elements;
    const caixas = [...grupo.querySelectorAll('[name="pessoas[]"]')];
    const atualizar = (escolhida) => {
        const umaSo = tipo.value !== '' && grupo.dataset.umaPessoa.split(',').includes(tipo.value);

        // Sem departamento não há lista.
        grupo.hidden = departamento.value === '';
        grupo.closest('form').querySelector('[data-sem-departamento]').hidden = !grupo.hidden;

        todo.disabled = umaSo || departamento.value === '';
        todo.closest('label').hidden = todo.disabled;
        if (todo.disabled) todo.checked = false;

        caixas.forEach((caixa) => {
            const deFora = grupo.hidden || caixa.dataset.departamento !== departamento.value;
            caixa.closest('label').hidden = deFora;
            caixa.disabled = deFora || todo.checked;
            if (caixa.disabled) caixa.checked = false;
        });

        // Escolher outra pessoa substitui a anterior.
        if (umaSo) {
            const manter = escolhida?.checked ? escolhida : caixas.find((caixa) => caixa.checked);
            caixas.forEach((caixa) => { caixa.checked = caixa === manter; });
        }
        grupo.querySelector('[data-sem-pessoas]').hidden = caixas.some((caixa) => !caixa.closest('label').hidden);
    };
    grupo.addEventListener('change', (evento) => atualizar(evento.target));
    [tipo, departamento].forEach((campo) => campo.addEventListener('change', () => atualizar()));
    atualizar();
});
