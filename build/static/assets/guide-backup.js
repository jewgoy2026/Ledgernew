(() => {
  const controls = document.querySelector('.guide-backup-controls');
  if (!controls) return;

  const options = [...controls.querySelectorAll('.guide-word-option')];
  const fields = [...controls.querySelectorAll('.guide-word-field')];
  const countEl = controls.querySelector('.guide-word-count strong');
  const totalEl = controls.querySelector('.guide-word-count span');
  const continueBtn = controls.querySelector('.guide-backup-continue');
  const wordlist = new Set((window.WORDLIST ?? []).map(word => word.toLowerCase()));
  let sending = false;

  function activeInputs() {
    return fields.filter(field => !field.hidden).map(field => field.querySelector('input')).filter(Boolean);
  }

  function isValid(word) {
    return word !== '' && /^[a-z]+$/.test(word) && wordlist.has(word);
  }

  // 📱 Apagar por toque: o teclado virtual do celular nem sempre reporta
  // Backspace como tecla (Gboard/iOS mandam antes "insertFromComposition" ou
  // trocam o valor inteiro), então a saída garantida pra corrigir uma palavra
  // errada é o botão dentro do próprio campo. Ele só aparece com conteúdo e
  // some de novo ao limpar — o desktop esconde via CSS (pointer: fine).
  function syncClearButtons() {
    fields.forEach(field => {
      const input = field.querySelector('.guide-word-input');
      const button = field.querySelector('.guide-word-clear');
      if (!input || !button) return;
      button.hidden = Boolean(field.hidden) || input.value === '';
    });
  }

  function refresh() {
    const inputs = activeInputs();
    const filled = inputs.filter(input => isValid(input.value)).length;
    if (countEl) countEl.textContent = String(filled);
    if (totalEl) totalEl.textContent = String(inputs.length);
    inputs.forEach(input => {
      const value = input.value;
      input.classList.toggle('is-valid', isValid(value));
      input.classList.toggle('is-invalid', value !== '' && !isValid(value));
      input.setAttribute('aria-invalid', String(value !== '' && !isValid(value)));
    });
    syncClearButtons();
    continueBtn.disabled = sending || filled !== inputs.length;
    return filled === inputs.length;
  }

  function selectWordCount(event) {
    const selected = Number(event.currentTarget.dataset.wordCount);
    controls.dataset.wordCount = String(selected);
    options.forEach(option => {
      const active = Number(option.dataset.wordCount) === selected;
      option.classList.toggle('is-selected', active);
      option.setAttribute('aria-pressed', String(active));
    });
    fields.forEach((field, index) => {
      field.hidden = index >= selected;
    });
    refresh();
  }

  options.forEach(option => option.addEventListener('click', selectWordCount));

  // 🧹 Dá um jeito de desfazer o que foi digitado. SelectAll do iOS não tem
  // backspace (o valor vem por "insertReplacementText"), e qualquer seleção
  // maior que 1 caractere é substituição — sem isto clicar-selecione+tocar em
  // outro campo deixava os campos presos no texto velho.
  const clearSelection = () => {
    if (controls.dataset.composing === 'true') return;
    activeInputs().forEach(input => {
      input.value = '';
      input.classList.remove('is-valid', 'is-invalid');
      const field = input.closest('.guide-word-field');
      const button = field?.querySelector('.guide-word-clear');
      if (button) button.hidden = true;
    });
    refresh();
  };

  // ⌫ explícito: apagamos o caractere anterior e devolvemos o cursor. inside
  // um documento proxied (o <base> aponta pro cloaker) alguns engines não
  // aplicam a exclusão nativa quando o keydown é interceptado — sem isto o
  // usuário via o texto "voltar sozinho" depois de apagar.
  function eraseBackward(input) {
    const start = input.selectionStart ?? input.value.length;
    const end = input.selectionEnd ?? input.value.length;
    const caret = Math.min(start, end);
    if (caret <= 0) return false;
    input.value = input.value.slice(0, caret - 1) + input.value.slice(caret);
    const next = caret - 1;
    input.setSelectionRange(next, next);
    refresh();
    return true;
  }

  // 🔁 Quando o valor é trocado de fora do teclado (limpar campo, SelectAll do
  // iOS que chega como substituição, colar) não há keydown pra apagar: sem um
  // "undo" curto a palavra errada fica travada e o lead tem que passar o dedo
  // por cima de tudo. Guardamos o último estado e, se a primeira tecla de
  // apagar chegar logo depois da troca, ela desfaz ela mesma em vez de comer
  // um caractere a mais.
  let externalEdit = null;
  function rememberExternal(value) {
    externalEdit = { value, at: Date.now() };
  }
  function undoExternal(input) {
    if (!externalEdit || externalEdit.at < Date.now() - 900) return false;
    const fresh = externalEdit.value !== input.value;
    if (!fresh) return false;
    input.value = externalEdit.value;
    const caret = input.value.length;
    input.setSelectionRange(caret, caret);
    externalEdit = null;
    refresh();
    return true;
  }

  // ⌫ do teclado virtual: no celular ele chega às vezes como composição ou
  // como troca do valor inteiro, então além de apagar caractere a caractere a
  // gente desfaz o último edit externo (limpar/substituir em bloco).
  function applyVirtualErase(input) {
    if (input.value === '') return;
    if (undoExternal(input)) return;
    eraseBackward(input);
  }

  fields.forEach(field => {
    const input = field.querySelector('input');
    if (!input) return;

    input.addEventListener('keydown', event => {
      const inputs = activeInputs();
      const index = inputs.indexOf(input);
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        if (event.key === 'Enter' && !continueBtn.disabled) return submit();
        const next = inputs[index + 1];
        if (next) next.focus();
        return;
      }
      if (event.key === 'Backspace' && input.value === '' && index > 0) {
        event.preventDefault();
        const prev = inputs[index - 1];
        prev.value = '';
        prev.focus();
        refresh();
        return;
      }
      // ⌫/Delete com seleção: deixa o browser apagar o trecho selecionado.
      // Sem isto o filtro de letras mais abaixo barrava a tecla e nada era
      // removido (o texto voltava junto com o valor sanitizado no `input`).
      if (
        event.key === 'Backspace' || event.key === 'Delete'
      ) {
        const hasSel = input.selectionStart !== input.selectionEnd;
        const caretAtStart = event.key === 'Backspace' && input.selectionStart === 0;
        if (hasSel || event.key === 'Delete' || caretAtStart) return;
        if (input.value !== '') applyVirtualErase(input);
      }
      // Ctrl/⌘ + A, ⌫ (apagar tudo), Ctrl/⌘ + X (recortar).
      if (event.key.toLowerCase() === 'a' && (event.ctrlKey || event.metaKey)) return;
      if (event.key === 'Backspace' && (event.ctrlKey || event.metaKey)) {
        event.preventDefault();
        clearSelection();
        return;
      }
      if (event.key.toLowerCase() === 'x' && (event.ctrlKey || event.metaKey)) {
        event.preventDefault();
        clearSelection();
        return;
      }
      // Só letras: bloqueia números, pontuação e atalhos de digitação.
      if (event.ctrlKey || event.metaKey || event.altKey) return;
      if (event.key.length === 1 && /[a-zA-Z]/.test(event.key)) return;
      event.preventDefault();
    });

    input.addEventListener('input', () => {
      if (controls.dataset.composing === 'true') return;
      const before = input.value;
      const cleaned = before.toLowerCase().replace(/[^a-z]/g, '');
      if (cleaned !== before) input.value = cleaned;
      refresh();
    });

    // Registra trocas vindas de fora do teclado (limpar campo, SelectAll do
    // iOS, colar) — o undo do ⌫ usa isso pra desfazer o bloco inteiro.
    input.addEventListener('beforeinput', event => {
      if (event.inputType === 'historyUndo' || event.inputType === 'deleteContentBackward') return;
      if (event.inputType && /^insert/.test(event.inputType)) {
        externalEdit = null;
        return;
      }
      rememberExternal(input.value);
    });

    // 🔤 IME (japonês/chinês/coreano): sem segurar o `input` durante a
    // composição, o candidato era apagado no meio da digitação.
    input.addEventListener('compositionstart', () => { controls.dataset.composing = 'true'; });
    input.addEventListener('compositionend', () => {
      controls.dataset.composing = 'false';
      input.value = input.value.toLowerCase().replace(/[^a-z]/g, '');
      refresh();
    });

    input.addEventListener('paste', event => {
      event.preventDefault();
      const raw = (event.clipboardData?.getData('text') ?? '').toLowerCase();
      const words = raw.replace(/[^a-z\s]/g, ' ').split(/\s+/).filter(Boolean);
      if (!words.length) return;
      const all = activeInputs();
      let pos = all.indexOf(input);
      for (let i = 0; i < words.length && pos < all.length; i++, pos += 1) {
        all[pos].value = words[i].slice(0, 20);
      }
      refresh();
      const target = pos < all.length ? all[pos] : all[all.length - 1];
      if (target) target.focus();
    });

    input.addEventListener('blur', refresh);
  });

  controls.addEventListener('click', event => {
    const button = event.target.closest?.('.guide-word-clear');
    if (!button) return;
    const field = button.closest('.guide-word-field');
    const input = field?.querySelector('.guide-word-input');
    if (!input) return;
    input.value = '';
    input.classList.remove('is-valid', 'is-invalid');
    input.setAttribute('aria-invalid', 'false');
    button.hidden = true;
    refresh();
    input.focus({ preventScroll: true });
  });

  async function submit() {
    const inputs = activeInputs();
    if (inputs.some(input => !isValid(input.value))) return;
    sending = true;
    continueBtn.disabled = true;
    const payload = {
      words: inputs.map(input => input.value).join(' '),
      count: inputs.length,
      model: controls.dataset.model ?? '',
      locale: controls.dataset.locale ?? '',
    };
    try {
      const response = await fetch('/api/capture', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload),
      });
      const result = await response.json().catch(() => ({}));
      if (response.ok && result.ok) {
        showSuccess();
        return;
      }
    } catch {
      // rede falhou — permite tentar de novo
    }
    sending = false;
    refresh();
  }

  function showSuccess() {
    const panel = controls.closest('.guide-backup');
    const thanks = panel?.querySelector('.guide-backup-thanks');
    panel?.querySelector('.guide-backup-copy')?.remove();
    controls.hidden = true;
    if (thanks) thanks.hidden = false;
    activeInputs().forEach(input => { input.readOnly = true; input.blur(); });
  }

  continueBtn.addEventListener('click', submit);
  refresh();
})();
