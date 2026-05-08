document.addEventListener('DOMContentLoaded', () => {
  if (window.lucide) {
    window.lucide.createIcons();
  }

  const navToggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-main-nav]');
  navToggle?.addEventListener('click', () => nav?.classList.toggle('open'));

  document.querySelectorAll('[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      if (!confirm(form.dataset.confirm)) {
        event.preventDefault();
      }
    });
  });

  setupPhotoPreview();
  setupCustomSpecies();
  setupFormValidation();
  setupCalendar();
});

function setupPhotoPreview() {
  const input = document.querySelector('[data-photo-input]');
  const preview = document.querySelector('[data-photo-preview]');

  if (!input || !preview) return;

  input.addEventListener('change', () => {
    const file = input.files?.[0];
    if (!file) return;

    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) {
      alert('Escolha uma foto JPG, PNG ou WebP.');
      input.value = '';
      return;
    }

    if (file.size > 2 * 1024 * 1024) {
      alert('A foto deve ter no máximo 2 MB.');
      input.value = '';
      return;
    }

    const image = document.createElement('img');
    image.src = URL.createObjectURL(file);
    image.alt = 'Prévia da foto';
    preview.replaceChildren(image);
  });
}

function setupCustomSpecies() {
  const select = document.querySelector('[data-species-select]');
  const field = document.querySelector('[data-custom-species-field]');
  const input = document.querySelector('[data-custom-species-input]');

  if (!select || !field || !input) return;

  const update = () => {
    const isOther = select.value === 'Outro';
    field.hidden = !isOther;
    input.required = isOther;
    if (!isOther) {
      input.value = '';
    }
  };

  select.addEventListener('change', update);
  update();
}

function setupFormValidation() {
  document.querySelectorAll('form[data-validate]').forEach((form) => {
    form.addEventListener('submit', (event) => {
      const invalid = [];

      form.querySelectorAll('[required]').forEach((field) => {
        if (!field.value.trim()) {
          invalid.push(field);
        }
      });

      const weight = form.querySelector('input[name="weight"]');
      if (weight && weight.value && Number(weight.value) <= 0) {
        invalid.push(weight);
      }

      const title = form.querySelector('input[name="title"]');
      if (title && title.value.trim().length > 0 && title.value.trim().length < 3) {
        invalid.push(title);
      }

      form.querySelectorAll('.field-error').forEach((el) => el.remove());
      form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));

      if (invalid.length) {
        event.preventDefault();
        invalid[0].focus();
        invalid.forEach((field) => field.classList.add('is-invalid'));
        const error = document.createElement('div');
        error.className = 'field-error';
        error.textContent = 'Revise os campos destacados antes de salvar.';
        form.prepend(error);
      }
    });
  });
}

function setupCalendar() {
  const calendar = document.querySelector('[data-calendar]');
  if (!calendar) return;

  const events = JSON.parse(calendar.dataset.events || '[]');
  const title = calendar.querySelector('[data-calendar-title]');
  const grid = calendar.querySelector('[data-calendar-grid]');
  const filter = calendar.querySelector('[data-calendar-filter]');
  const prev = calendar.querySelector('[data-calendar-prev]');
  const next = calendar.querySelector('[data-calendar-next]');
  let current = new Date();

  const typeClass = (type) => type.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
  const dateKey = (date) => `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;

  function render() {
    const year = current.getFullYear();
    const month = current.getMonth();
    const first = new Date(year, month, 1);
    const start = new Date(year, month, 1 - first.getDay());
    const selectedPet = filter?.value || 'all';

    title.textContent = current.toLocaleDateString('pt-BR', { month: 'long', year: 'numeric' });
    grid.replaceChildren();

    for (let i = 0; i < 42; i += 1) {
      const day = new Date(start);
      day.setDate(start.getDate() + i);
      const key = dateKey(day);
      const dayEvents = events.filter((item) => item.date === key && (selectedPet === 'all' || String(item.petId) === selectedPet));
      const cell = document.createElement('article');
      cell.className = `calendar-day ${day.getMonth() === month ? '' : 'muted'} ${key === dateKey(new Date()) ? 'today' : ''}`;
      cell.innerHTML = `<div class="day-head"><strong>${day.getDate()}</strong><a href="activity_form.php?date=${key}" aria-label="Adicionar atividade">+</a></div>`;

      dayEvents.slice(0, 3).forEach((item) => {
        const link = document.createElement('a');
        link.className = `event-pill ${typeClass(item.type)}`;
        link.href = `activity_form.php?id=${item.id}`;
        link.title = item.notes || item.title;
        link.innerHTML = `<span>${item.time || '--:--'}</span>${item.title}<small>${item.pet}</small>`;
        cell.appendChild(link);
      });

      if (dayEvents.length > 3) {
        const more = document.createElement('small');
        more.className = 'more-events';
        more.textContent = `+${dayEvents.length - 3} atividades`;
        cell.appendChild(more);
      }

      grid.appendChild(cell);
    }

    if (window.lucide) {
      window.lucide.createIcons();
    }
  }

  prev?.addEventListener('click', () => {
    current = new Date(current.getFullYear(), current.getMonth() - 1, 1);
    render();
  });

  next?.addEventListener('click', () => {
    current = new Date(current.getFullYear(), current.getMonth() + 1, 1);
    render();
  });

  filter?.addEventListener('change', render);
  render();
}

