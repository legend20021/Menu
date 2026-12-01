(function () {
  let publicMenuSignature = '';
  const deferredDialogRefresh = new WeakSet();

  const money = (cents) => '$' + ((Number(cents) || 0) / 100).toLocaleString('es-CO', {
    maximumFractionDigits: 2,
  });
  const toCents = (amount) => Math.round((Number(String(amount ?? '').trim().replace(',', '.')) || 0) * 100);
  const text = (tag, className, value) => {
    const node = document.createElement(tag);
    if (className) node.className = className;
    node.textContent = value == null ? '' : String(value);
    return node;
  };
  const request = async (url, options) => {
    const response = await fetch(url, options);
    const result = await response.json();
    if (!response.ok) throw new Error(result.error || 'No se pudo completar la solicitud.');
    return result;
  };
  const optimizePhoto = async (file) => {
    if (typeof createImageBitmap !== 'function') return file;
    const bitmap = await createImageBitmap(file);
    try {
      if (bitmap.width * bitmap.height > 40000000) {
        throw new Error('La imagen tiene demasiados píxeles para procesarla en este dispositivo.');
      }
      const scale = Math.min(1, 1600 / Math.max(bitmap.width, bitmap.height));
      if (scale === 1 && file.size <= 400 * 1024) return file;
      const canvas = document.createElement('canvas');
      canvas.width = Math.max(1, Math.round(bitmap.width * scale));
      canvas.height = Math.max(1, Math.round(bitmap.height * scale));
      canvas.getContext('2d').drawImage(bitmap, 0, 0, canvas.width, canvas.height);
      const optimized = await new Promise((resolve) => canvas.toBlob(resolve, 'image/webp', 0.82));
      if (!optimized || optimized.size >= file.size) return file;
      const name = file.name.replace(/\.[^.]+$/, '') + '.webp';
      return new File([optimized], name, { type: 'image/webp', lastModified: file.lastModified });
    } finally {
      bitmap.close();
    }
  };

  function applyPublicBrand(settings) {
    let brand;
    try {
      brand = typeof settings?.brand_config === 'string'
        ? JSON.parse(settings.brand_config)
        : settings?.brand_config;
    } catch (error) {
      console.error('La configuración de marca guardada no tiene un formato válido.', error);
      return;
    }
    if (!brand || typeof brand !== 'object' || Array.isArray(brand)) return;
    const name = typeof brand.name === 'string' ? brand.name.trim() : '';
    const logo = typeof brand.logo === 'string' && /^imagenes\/brand\/[a-f0-9]{32}\.(?:png|jpg|webp)$/i.test(brand.logo)
      ? brand.logo
      : '';
    const favicon = typeof brand.favicon === 'string' && /^imagenes\/brand\/[a-f0-9]{32}\.(?:ico|png)$/i.test(brand.favicon)
      ? brand.favicon
      : 'data:,';
    const brandTitle = name || 'MENU';
    document.title = `${brandTitle} · Carta digital`;
    const icon = document.querySelector('link[rel="icon"]');
    if (icon) icon.href = favicon;
    document.querySelectorAll('[data-brand-title]').forEach((node) => { node.dataset.labelTitle = brandTitle; });
    document.querySelectorAll('[data-brand-name]').forEach((node) => {
      if (!node.dataset.brandFallback) node.dataset.brandFallback = node.textContent.trim();
      node.textContent = name || node.dataset.brandFallback;
    });
    document.querySelectorAll('img[data-brand-logo]').forEach((image) => {
      image.hidden = !logo;
      if (logo) image.src = logo;
      else image.removeAttribute('src');
    });
    document.querySelectorAll('[data-brand-row]').forEach((row) => { row.hidden = !logo && !name; });
    document.querySelectorAll('[data-brand-welcome]').forEach((node) => {
      const value = brand[node.dataset.brandWelcome];
      if (typeof value === 'string') node.textContent = value;
    });
    document.querySelectorAll('[data-brand-copy]').forEach((node) => {
      if (!node.dataset.brandCopyFallback) node.dataset.brandCopyFallback = node.textContent.trim();
      const value = brand[node.dataset.brandCopy];
      node.textContent = typeof value === 'string' && value.trim() ? value : node.dataset.brandCopyFallback;
    });
  }

  async function applyPublicPalette(settings) {
    let palette;
    try {
      palette = typeof settings?.palette_config === 'string'
        ? JSON.parse(settings.palette_config)
        : settings?.palette_config;
    } catch (error) {
      console.error('La paleta guardada no tiene un formato válido.', error);
      return;
    }
    const { applyPalette } = await import('@theme/config-store');
    applyPalette({ palette });
  }

  function makeDishCard(dish, allergens, dialog) {
    const item = document.createElement('li');
    item.dataset.dish = String(dish.id);
    const button = document.createElement('button');
    button.type = 'button';
    button.setAttribute('aria-haspopup', 'dialog');
    button.setAttribute('aria-controls', dialog.id);
    button.className = 'group flex w-full items-center gap-3.5 py-3.5 text-start focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-accent md:border-b md:border-on-surface/8';
    button.addEventListener('click', () => dialog.showModal());

    const details = document.createElement('span');
    details.className = 'flex min-w-0 flex-1 flex-col gap-0.5';
    if (dish.recommended) details.append(text('span', 'text-[0.6875rem] font-semibold text-interactive', '★ Recomendado'));
    details.append(text('span', 'text-[0.9375rem] font-semibold leading-snug text-on-surface', dish.name));
    if (dish.description) details.append(text('span', 'line-clamp-2 text-[0.8125rem] leading-normal text-on-surface/65', dish.description));
    if (dish.allergens?.length) {
      const icons = document.createElement('span');
      icons.className = 'mt-0.5 flex items-center gap-1 text-[0.75rem] leading-none';
      const names = [];
      dish.allergens.forEach((allergen) => {
        const info = allergens.get(Number(allergen.id));
        if (!info) return;
        names.push(info.name);
        const icon = text('span', '', info.icon || '•');
        icon.setAttribute('aria-hidden', 'true');
        icons.append(icon);
      });
      if (names.length) {
        icons.title = 'Alérgenos: ' + names.join(', ');
        const accessible = text('span', 'sr-only', 'Alérgenos: ' + names.join(', '));
        icons.prepend(accessible);
        details.append(icons);
      }
    }
    const price = dish.options?.length > 1
      ? Math.min(...dish.options.map((option) => Number(option.price_cents) || 0))
      : Number(dish.price_cents) || 0;
    const priceLine = document.createElement('span');
    priceLine.className = 'mt-1 text-[0.9375rem] font-semibold tabular-nums text-on-surface';
    if (dish.options?.length > 1) priceLine.append(text('span', 'text-xs font-normal text-on-surface/60', 'desde '));
    priceLine.append(text('span', '', money(price)));
    details.append(priceLine);

    const photoWrap = document.createElement('span');
    photoWrap.className = 'relative size-[4.75rem] shrink-0 md:size-24';
    const image = document.createElement('img');
    image.src = dish.photo || 'imagenes/restaurante/mar-terraza-la-paz.jpg';
    image.alt = '';
    image.loading = 'lazy';
    image.width = 600;
    image.height = 600;
    image.className = 'size-full rounded-[14px] bg-surface-secondary object-cover';
    const imageFrame = document.createElement('span');
    imageFrame.className = 'block size-full overflow-hidden rounded-[14px] bg-surface-secondary';
    imageFrame.append(image);
    const addMark = text('span', 'absolute -bottom-1.5 -end-1.5 inline-flex size-7 items-center justify-center rounded-full bg-white text-lg font-medium leading-none text-on-surface shadow-[0_2px_8px_rgb(22_52_61/0.18)] ring-1 ring-on-surface/10 motion-safe:transition group-hover:bg-on-surface group-hover:text-white', '+');
    addMark.setAttribute('aria-hidden', 'true');
    photoWrap.append(imageFrame, addMark);
    button.append(details, photoWrap);
    item.append(button);
    return item;
  }

  function makeChoice(name, label, value, price, checked, kind) {
    const wrap = document.createElement('label');
    wrap.className = 'cursor-pointer';
    const input = document.createElement('input');
    input.type = kind === 'option' ? 'radio' : 'checkbox';
    input.name = kind === 'option' ? name : '';
    input.value = value;
    input.className = 'peer sr-only';
    if (kind === 'option') {
      input.dataset.optionPrice = String(price);
      if (checked) input.checked = true;
    } else {
      input.dataset.aderezo = '';
      input.dataset.addonPrice = String(price);
    }
    const chip = document.createElement('span');
    chip.className = 'db-addon-chip inline-flex min-h-11 items-center gap-2 rounded-full border border-border bg-white px-4 text-sm peer-checked:border-interactive peer-checked:bg-interactive peer-checked:text-interactive-text peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-accent';
    if (kind === 'addon') {
      const mark = document.createElement('span');
      mark.className = 'db-addon-mark';
      mark.setAttribute('aria-hidden', 'true');
      mark.append(text('span', 'db-addon-mark__plus', '+'));
      mark.append(text('span', 'db-addon-mark__check', '✓'));
      chip.append(mark);
    }
    chip.append(text('span', '', label));
    if (kind === 'option' || Number(price) > 0) {
      chip.append(text('span', 'whitespace-nowrap text-xs opacity-75', money(price)));
    }
    wrap.append(input, chip);
    return wrap;
  }

  function makeDishDialog(dish, allergens, dishes) {
    const options = dish.options || [];
    const initialOption = options.length > 1
      ? options.reduce((cheapest, option) => Number(option.price_cents) < Number(cheapest.price_cents) ? option : cheapest)
      : null;
    const initialPrice = Number(initialOption?.price_cents ?? dish.price_cents) || 0;
    const host = document.createElement('s-dialog');
    const dialog = document.createElement('dialog');
    dialog.id = 'dish-' + dish.id;
    dialog.dataset.databaseDish = '';
    dialog.setAttribute('aria-labelledby', 'dish-title-' + dish.id);
    dialog.className = 'm-0 mt-auto h-fit max-h-[92svh] w-full max-w-none overflow-hidden rounded-t-[28px] bg-surface p-0 text-on-surface shadow-xl backdrop:bg-ink-deep/65 backdrop:backdrop-blur-sm md:m-auto md:h-[min(620px,86svh)] md:max-h-[86svh] md:max-w-4xl md:rounded-[28px]';
    const sheet = document.createElement('dish-sheet');
    sheet.id = 'dish-sheet-' + dish.id;
    sheet.dataset.key = String(dish.id);
    sheet.dataset.title = dish.name;
    sheet.dataset.thumb = dish.photo || 'imagenes/restaurante/mar-terraza-la-paz.jpg';
    sheet.dataset.price = String(initialPrice);
    sheet.dataset.basePrice = String(dish.price_cents || 0);
    sheet.dataset.moneyFormat = '${{amount_with_comma_separator}}';
    sheet.className = 'grid max-h-[92svh] grid-rows-[auto_minmax(0,1fr)] md:h-full md:max-h-none md:grid-cols-[minmax(0,1fr)_minmax(0,1fr)] md:grid-rows-1';

    const gallery = document.createElement('div');
    gallery.className = 'relative min-w-0 overflow-hidden bg-on-surface md:h-full';
    const photos = dish.photos?.length ? dish.photos : [dish.photo || 'imagenes/restaurante/mar-terraza-la-paz.jpg'];
    const track = document.createElement('div');
    track.dataset.gallery = '';
    track.className = 'flex h-full w-full min-w-0 snap-x snap-mandatory overflow-x-auto overscroll-x-contain scroll-smooth [scrollbar-width:none]';
    photos.forEach((src) => {
      const slide = document.createElement('div');
      slide.className = 'w-full shrink-0 snap-center md:h-full';
      const image = document.createElement('img');
      image.src = src;
      image.alt = '';
      image.loading = 'lazy';
      image.width = 1200;
      image.height = 1200;
      image.className = 'aspect-[4/3] size-full object-cover md:aspect-auto md:h-full';
      slide.append(image);
      track.append(slide);
    });
    gallery.append(track);
    if (photos.length > 1) {
      const dots = document.createElement('div');
      dots.dataset.dots = '';
      dots.setAttribute('aria-hidden', 'true');
      dots.className = 'pointer-events-none absolute inset-x-0 bottom-3 flex justify-center gap-1.5';
      photos.forEach((_, index) => {
        const dot = document.createElement('span');
        dot.className = 'h-1.5 w-1.5 rounded-full bg-white/55 transition-all data-[active=true]:w-5 data-[active=true]:bg-white';
        dot.dataset.active = String(index === 0);
        dots.append(dot);
      });
      gallery.append(dots);
      const counter = text('span', 'absolute start-4 top-4 rounded-full bg-black/45 px-2.5 py-1 text-xs text-white backdrop-blur', '');
      counter.append(text('span', '', '1'), document.createTextNode(`/${photos.length} fotos`));
      counter.firstElementChild.dataset.photoIndex = '';
      gallery.append(counter);
      [[-1, 'Foto anterior', '‹', 'start-3'], [1, 'Foto siguiente', '›', 'end-3']].forEach(([direction, label, icon, side]) => {
        const control = text('button', `absolute ${side} top-1/2 inline-flex size-11 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl leading-none text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-white`, icon);
        control.type = 'button';
        control.setAttribute('commandfor', sheet.id);
        control.setAttribute('command', direction < 0 ? '--prev' : '--next');
        control.setAttribute('aria-label', label);
        gallery.append(control);
      });
    }
    const close = text('button', 'absolute end-3 top-3 inline-flex size-11 items-center justify-center rounded-full bg-white/95 text-on-surface shadow-lg hover:bg-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white', '×');
    close.type = 'button';
    close.setAttribute('aria-label', 'Cerrar');
    close.addEventListener('click', () => dialog.close());
    gallery.append(close);

    const content = document.createElement('div');
    content.className = 'flex min-h-0 flex-col md:h-full';
    const scroll = document.createElement('div');
    scroll.className = 'flex flex-1 flex-col overflow-y-auto overscroll-contain px-5 pt-5 md:ps-8 md:pe-6 md:pt-8';
    const titleRow = document.createElement('div');
    titleRow.className = 'flex items-start justify-between gap-4';
    titleRow.append(text('h2', 'font-heading text-[1.75rem] leading-tight text-balance md:text-4xl', dish.name));
    titleRow.firstElementChild.id = 'dish-title-' + dish.id;
    titleRow.append(text('p', 'shrink-0 pt-1 text-xl font-medium text-accent', initialOption ? `Desde ${money(initialPrice)}` : money(initialPrice)));
    scroll.append(titleRow);
    if (dish.description) scroll.append(text('p', 'richtext mt-3 text-[0.95rem] text-pretty text-on-surface-secondary', dish.description));

    if (dish.allergens?.length) {
      const names = dish.allergens.map((allergen) => allergens.get(Number(allergen.id))).filter(Boolean);
      if (names.length) {
        const section = document.createElement('section');
        section.className = 'mt-4 rounded-[16px] bg-surface-secondary/60 p-3';
        section.setAttribute('aria-label', 'Alérgenos');
        section.append(text('p', 'text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70', 'Alérgenos'));
        const list = document.createElement('ul');
        list.className = 'mt-2 flex flex-wrap gap-1.5';
        names.forEach((allergen) => list.append(text('li', 'inline-flex h-8 items-center gap-1.5 rounded-full bg-white px-2.5 text-sm font-medium text-on-surface ring-1 ring-on-surface/10', `${allergen.icon || ''} ${allergen.name}`.trim())));
        section.append(list);
        scroll.append(section);
      }
    }

    const paired = (dish.pairs || []).map((id) => dishes.find((item) => Number(item.id) === Number(id))).filter(Boolean);
    if (paired.length) {
      const section = document.createElement('section');
      section.className = 'mt-4';
      section.append(text('p', 'text-xs font-semibold uppercase tracking-[0.14em] text-on-surface/70', 'Combina con'));
      const list = document.createElement('ul');
      list.className = 'mt-2 flex flex-wrap gap-1.5';
      paired.forEach((item) => {
        const row = document.createElement('li');
        const link = text('button', 'inline-flex h-9 items-center gap-2 rounded-full bg-accent-tint px-3 text-sm font-medium text-on-surface ring-1 ring-accent/20 hover:bg-accent-soft/40', item.name);
        link.type = 'button';
        link.addEventListener('click', () => document.getElementById('dish-' + item.id)?.showModal());
        row.append(link);
        list.append(row);
      });
      section.append(list);
      scroll.append(section);
    }

    if (options.length > 1) {
      const fieldset = document.createElement('fieldset');
      fieldset.className = 'mt-6';
      fieldset.append(text('legend', 'mb-2.5 text-xs font-medium uppercase tracking-[0.18em]', 'Elige una opción'));
      const choices = document.createElement('div');
      choices.className = 'flex flex-wrap gap-2';
      options.forEach((option) => choices.append(makeChoice('dish-option-' + dish.id, option.name, option.name, option.price_cents, option === initialOption, 'option')));
      fieldset.append(choices);
      scroll.append(fieldset);
    }

    if (dish.addons?.length) {
      const fieldset = document.createElement('fieldset');
      fieldset.className = 'mt-6';
      fieldset.append(text('legend', 'mb-1 text-xs font-medium uppercase tracking-[0.18em]', 'Aderezos y extras'));
      const hasPaidAddons = dish.addons.some((addon) => Number(addon.price_cents) > 0);
      fieldset.append(text('p', 'mb-2.5 text-sm text-on-surface-secondary', hasPaidAddons
        ? 'Elige los que quieras. El precio indicado se suma al plato.'
        : 'Elige los que quieras, sin costo extra.'));
      const choices = document.createElement('div');
      choices.className = 'flex flex-wrap gap-2';
      dish.addons.forEach((addon) => choices.append(makeChoice('', addon.name, addon.name, addon.price_cents, false, 'addon')));
      fieldset.append(choices);
      scroll.append(fieldset);
    }

    const footer = document.createElement('div');
    footer.className = 'sticky bottom-0 mt-6 flex items-center gap-2 border-t border-on-surface/10 bg-surface px-5 pt-3.5 pb-[max(1.25rem,env(safe-area-inset-bottom))] shadow-[0_-10px_24px_-18px_rgba(22,52,61,0.35)] md:mt-auto md:ps-8 md:pe-6 md:pt-4 md:pb-7';
    const quantity = document.createElement('div');
    quantity.className = 'flex h-12 shrink-0 items-center rounded-full bg-on-surface/[0.06]';
    const decrement = text('button', 'inline-flex size-10 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10', '−');
    decrement.type = 'button';
    decrement.setAttribute('commandfor', sheet.id);
    decrement.setAttribute('command', '--decrease');
    decrement.setAttribute('aria-label', 'Quitar uno');
    const amount = document.createElement('input');
    amount.type = 'number';
    amount.value = '1';
    amount.min = '1';
    amount.max = '20';
    amount.inputMode = 'numeric';
    amount.dataset.quantity = '';
    amount.setAttribute('aria-label', 'Cantidad');
    amount.className = 'w-6 bg-transparent text-center text-lg font-bold tabular-nums text-on-surface [appearance:textfield]';
    const increment = text('button', 'inline-flex size-10 items-center justify-center rounded-full text-on-surface hover:bg-on-surface/10', '+');
    increment.type = 'button';
    increment.setAttribute('commandfor', sheet.id);
    increment.setAttribute('command', '--increase');
    increment.setAttribute('aria-label', 'Agregar uno');
    quantity.append(decrement, amount, increment);
    const add = document.createElement('button');
    add.type = 'button';
    add.setAttribute('commandfor', sheet.id);
    add.setAttribute('command', '--add');
    add.className = 'inline-flex h-14 min-w-0 flex-1 items-center gap-1 rounded-full bg-on-surface ps-3 pe-1 text-white shadow-[0_6px_18px_rgba(22,52,61,0.25)] hover:bg-on-surface/90 active:scale-[0.98] motion-safe:transition sm:ps-5 sm:pe-2 sm:gap-2';
    add.append(text('span', 'db-add-label-full min-w-0 flex-1 truncate text-sm font-bold sm:text-base', 'Agregar al pedido'));
    add.append(text('span', 'db-add-label-short min-w-0 flex-1 truncate text-sm font-bold sm:text-base', 'Agregar'));
    const total = text('span', 'min-w-[4rem] shrink-0 rounded-full bg-white/15 px-2 py-1.5 text-center text-sm font-bold tabular-nums sm:min-w-[4.5rem] sm:px-3 sm:text-base', money(dish.price_cents));
    total.dataset.totalPrice = '';
    add.append(total);
    footer.append(quantity, add);
    content.append(scroll, footer);
    sheet.append(gallery, content);
    dialog.append(sheet);
    host.append(dialog);
    document.body.append(host);
    return { host, dialog };
  }

  function removePlaceholderChoices() {
    document.querySelectorAll('input[data-option-price][value="true"]').forEach((input) => input.closest('fieldset')?.remove());
    document.querySelectorAll('input[data-aderezo][value="true"]').forEach((input) => {
      const fieldset = input.closest('fieldset');
      input.closest('label')?.remove();
      if (fieldset && !fieldset.querySelector('[data-aderezo]')) fieldset.remove();
    });
  }

  async function renderPublicMenu() {
    const root = document.querySelector('#menu-tabs-root');
    if (!root) return;
    const data = await request('api.php?action=public', { cache: 'no-store' });
    const categories = data.categories || [];
    const dishes = data.dishes || [];
    const settings = data.settings || {};
    const signature = JSON.stringify({
      categories,
      dishes,
      allergens: data.allergens || [],
      brand: settings.brand_config || '',
      palette: settings.palette_config || '',
    });
    if (signature === publicMenuSignature) return;
    const openDialog = document.querySelector('dialog[open][data-database-dish]');
    if (openDialog) {
      if (!deferredDialogRefresh.has(openDialog)) {
        deferredDialogRefresh.add(openDialog);
        openDialog.addEventListener('close', () => {
          document.dispatchEvent(new CustomEvent('mesa:catalog-changed'));
        }, { once: true });
      }
      return;
    }
    applyPublicBrand(settings);
    await applyPublicPalette(settings);
    const allergens = new Map((data.allergens || []).map((item) => [Number(item.id), item]));
    const tablist = root.querySelector('[role=tablist]');
    const categorySlugs = new Set(categories.map((item) => item.slug));
    document.querySelectorAll('dialog[data-database-dish]').forEach((node) => node.closest('s-dialog')?.remove());
    const dialogs = new Map(dishes.map((dish) => [String(dish.id), makeDishDialog(dish, allergens, dishes).dialog]));

    categories.forEach((category) => {
      let tab = root.querySelector(`#tab-${CSS.escape(category.slug)}`);
      let panel = root.querySelector(`#panel-${CSS.escape(category.slug)}`);
      if (!tab && tablist) {
        tab = document.createElement('button');
        tab.type = 'button';
        tab.role = 'tab';
        tab.id = 'tab-' + category.slug;
        tab.dataset.panel = 'panel-' + category.slug;
        tab.setAttribute('aria-controls', tab.dataset.panel);
        tab.setAttribute('aria-selected', 'false');
        tab.tabIndex = -1;
        tab.setAttribute('commandfor', 'menu-tabs-root');
        tab.setAttribute('command', '--show');
        tab.className = 'shrink-0 rounded-full px-3.5 py-1.5 text-sm font-medium whitespace-nowrap text-on-surface/75 ring-1 ring-on-surface/12 motion-safe:transition-colors hover:text-on-surface hover:ring-on-surface/30 aria-selected:bg-on-surface aria-selected:font-semibold aria-selected:text-white aria-selected:ring-transparent focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent';
        tablist.append(tab);
      }
      if (tab) tab.textContent = category.slug === 'sug' ? 'Recomendados' : category.name;
      if (!panel) {
        panel = document.createElement('div');
        panel.id = 'panel-' + category.slug;
        panel.dataset.category = category.slug;
        panel.setAttribute('role', 'tabpanel');
        panel.setAttribute('aria-labelledby', 'tab-' + category.slug);
        panel.className = 'mx-auto max-w-5xl px-margin pt-1';
        const list = document.createElement('ul');
        list.setAttribute('role', 'list');
        list.className = 'grid grid-cols-1 divide-y divide-on-surface/8 md:grid-cols-2 md:gap-x-12 md:divide-y-0';
        panel.append(list);
        root.append(panel);
      }
      if (panel) {
        panel.hidden = tab?.getAttribute('aria-selected') !== 'true';
        const list = panel.querySelector('ul[role=list]') || panel.querySelector('ul');
        if (list) {
          list.replaceChildren(...dishes
            .filter((dish) => (dish.categories || []).includes(category.slug))
            .map((dish) => makeDishCard(dish, allergens, dialogs.get(String(dish.id)))));
        }
      }
    });

    root.querySelectorAll('[role=tab]').forEach((tab) => {
      const slug = tab.id.replace(/^tab-/, '');
      if (!categorySlugs.has(slug)) tab.remove();
    });
    root.querySelectorAll('[role=tabpanel]').forEach((panel) => {
      const slug = panel.id.replace(/^panel-/, '');
      if (!categorySlugs.has(slug)) panel.remove();
    });
    root.querySelectorAll('s-dialog').forEach((node) => {
      if (!node.querySelector('[data-database-dish]')) node.remove();
    });
    window.dispatchEvent(new CustomEvent('mesa:catalog-ready', { detail: data }));
    publicMenuSignature = signature;
  }

  class DbMenuManager extends HTMLElement {
    #ac;
    #data = { dishes: [], categories: [], allergens: [] };
    #photos = [];
    #coverId = '';
    #nextPhotoId = 0;
    #photoGeneration = 0;

    connectedCallback() {
      this.#ac = new AbortController();
      const opts = { signal: this.#ac.signal };
      this.addEventListener('click', (event) => this.#onClick(event), opts);
      this.addEventListener('submit', (event) => this.#onSubmit(event), opts);
      this.addEventListener('change', (event) => this.#onChange(event), opts);
      this.#load();
    }

    disconnectedCallback() {
      this.#ac?.abort();
      this.#photoGeneration++;
      this.#releasePhotoPreviews();
    }

    async #load(message = '') {
      const status = this.querySelector('[data-catalog-status]');
      const error = this.querySelector('[data-catalog-error]');
      if (status) status.textContent = 'Cargando catálogo…';
      if (error) error.hidden = true;
      try {
        this.#data = await request('api.php?action=dishes');
        this.#render();
        if (status) status.textContent = message;
      } catch (reason) {
        if (status) status.textContent = '';
        if (error) {
          error.textContent = reason instanceof Error ? reason.message : 'No se pudo cargar el catálogo.';
          error.hidden = false;
        }
      }
    }

    #render() {
      const list = this.querySelector('[data-catalog-list]');
      const empty = this.querySelector('[data-catalog-empty]');
      const count = this.querySelector('[data-catalog-count]');
      if (!list) return;
      const categories = new Map(this.#data.categories.map((item) => [item.slug, item.name]));
      const groups = this.#data.categories
        .map((category) => ({
          name: category.name,
          dishes: this.#data.dishes.filter((dish) => (dish.categories || []).includes(category.slug)),
        }))
        .filter((group) => group.dishes.length > 0);
      const knownSlugs = new Set(this.#data.categories.map((category) => category.slug));
      const unassigned = this.#data.dishes.filter((dish) =>
        !(dish.categories || []).some((slug) => knownSlugs.has(slug))
      );
      if (unassigned.length) groups.push({ name: 'Sin categoría', dishes: unassigned });

      const renderDish = (dish) => {
        const item = document.createElement('li');
        item.className = 'flex min-w-0 flex-col gap-3 rounded-[16px] bg-white p-3 ring-1 ring-on-surface/10 data-[hidden=true]:opacity-70';
        item.dataset.hidden = String(dish.hidden);
        const summary = document.createElement('div');
        summary.className = 'flex min-w-0 items-center gap-3';
        const image = document.createElement('img');
        image.src = dish.photo || 'imagenes/restaurante/mar-terraza-la-paz.jpg';
        image.onerror = () => {
          image.onerror = null;
          image.src = 'imagenes/restaurante/mar-terraza-la-paz.jpg';
        };
        image.alt = '';
        image.width = 64;
        image.height = 64;
        image.className = 'size-16 shrink-0 rounded-[12px] bg-on-surface/10 object-cover';
        const details = document.createElement('span');
        details.className = 'flex min-w-0 flex-1 flex-col gap-1';
        details.append(text('span', 'line-clamp-2 text-sm font-bold leading-snug', dish.name));
        details.append(text('span', 'text-base font-bold tabular-nums text-on-surface', money(dish.price_cents)));
        details.append(text('span', 'truncate text-xs text-on-surface/65', (dish.categories || []).map((slug) => categories.get(slug)).filter(Boolean).join(' · ') || 'Sin categoría'));
        const createdAt = new Date(String(dish.created_at || '').replace(' ', 'T'));
        const createdLabel = Number.isNaN(createdAt.getTime())
          ? 'Fecha no disponible'
          : new Intl.DateTimeFormat('es-MX', { day: 'numeric', month: 'short', year: 'numeric' }).format(createdAt);
        details.append(text('span', 'text-xs text-on-surface/55', `Creado ${createdLabel}`));
        summary.append(image, details);
        const actions = document.createElement('div');
        actions.className = 'flex items-center gap-2 border-t border-on-surface/10 pt-2';
        const visibility = text('span', dish.hidden ? 'mr-auto text-xs font-semibold text-on-surface/55' : 'mr-auto text-xs font-semibold text-[#2E7D4F]', dish.hidden ? 'Oculto en la carta' : 'Visible en la carta');
        const edit = text('button', 'inline-flex h-10 shrink-0 items-center justify-center rounded-full bg-on-surface px-4 text-sm font-semibold text-white hover:bg-on-surface/90', 'Editar');
        edit.type = 'button';
        edit.dataset.editDish = String(dish.id);
        const remove = text('button', 'inline-flex size-10 shrink-0 items-center justify-center rounded-full text-lg text-[#8F2E10] hover:bg-[#B4441C]/10', '×');
        remove.type = 'button';
        remove.dataset.deleteDish = String(dish.id);
        remove.setAttribute('aria-label', 'Eliminar ' + dish.name);
        actions.append(visibility, edit, remove);
        item.append(summary, actions);
        return item;
      };
      list.replaceChildren(...groups.map(({ name, dishes }) => {
        const group = document.createElement('li');
        group.className = 'col-span-full min-w-0';
        const heading = document.createElement('div');
        heading.className = 'mb-2 flex items-center justify-between gap-2';
        heading.append(
          text('h3', 'text-sm font-bold uppercase tracking-[0.12em] text-on-surface/65', name),
          text('span', 'text-xs font-semibold tabular-nums text-on-surface/50', `${dishes.length} ${dishes.length === 1 ? 'plato' : 'platos'}`)
        );
        const cards = document.createElement('ul');
        cards.setAttribute('role', 'list');
        cards.className = 'grid grid-cols-1 gap-2 sm:grid-cols-2 xl:grid-cols-3';
        cards.append(...dishes.map(renderDish));
        group.append(heading, cards);
        return group;
      }));
      if (count) count.textContent = `${this.#data.dishes.length} ${this.#data.dishes.length === 1 ? 'plato' : 'platos'} guardados`;
      if (empty) empty.hidden = this.#data.dishes.length > 0;
      this.#renderCategories();
      this.#renderChecks('[data-category-fields]', this.#data.categories, []);
      this.#renderChecks('[data-allergen-fields]', this.#data.allergens, []);
      this.#renderChecks('[data-pair-fields]', this.#data.dishes.map(({ id, name }) => ({ id, name })), []);
    }

    #renderCategories() {
      const list = this.querySelector('[data-category-list]');
      const count = this.querySelector('[data-category-count]');
      if (!list) return;
      if (count) count.textContent = String(this.#data.categories.length);
      list.replaceChildren(...this.#data.categories.map((category) => {
        const dishCount = Number(category.dish_count) || 0;
        const item = document.createElement('li');
        const form = document.createElement('form');
        form.dataset.categoryForm = '';
        form.dataset.categoryId = String(category.id);
        form.className = 'grid min-w-0 grid-cols-[minmax(0,1fr)_auto] items-end gap-x-2 gap-y-1.5 rounded-[12px] bg-white p-2 ring-1 ring-on-surface/10';
        const field = text('label', 'flex min-w-0 flex-col gap-0.5 text-xs font-semibold', 'Nombre de categoría');
        const input = document.createElement('input');
        input.type = 'text';
        input.name = 'name';
        input.required = true;
        input.maxLength = 100;
        input.value = category.name;
        input.setAttribute('aria-label', `Nombre de la categoría ${category.name}`);
        input.className = 'h-9 w-full min-w-0 rounded-[10px] border-0 bg-surface px-2.5 text-sm font-normal ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent';
        const usage = text(
          'span',
          'text-[0.6875rem] font-medium text-on-surface/60',
          dishCount > 0
            ? `Asignada a ${dishCount} ${dishCount === 1 ? 'plato' : 'platos'}; reasigna para eliminar.`
            : 'Sin platos asignados.'
        );
        field.append(input, usage);
        const actions = document.createElement('div');
        actions.className = 'flex shrink-0 items-center gap-1';
        const save = text('button', 'h-9 rounded-full bg-on-surface px-2.5 text-xs font-bold text-white hover:bg-on-surface/90 disabled:opacity-60', 'Guardar');
        save.type = 'submit';
        const remove = text('button', 'h-9 rounded-full px-2.5 text-xs font-semibold text-[#8F2E10] ring-1 ring-[#B4441C]/25 hover:bg-[#B4441C]/10 disabled:cursor-not-allowed disabled:opacity-50', 'Eliminar');
        remove.type = 'button';
        remove.dataset.deleteCategory = String(category.id);
        remove.disabled = dishCount > 0;
        remove.title = dishCount > 0 ? 'Reasigna o quita los platos antes de eliminar esta categoría.' : `Eliminar ${category.name}`;
        remove.setAttribute('aria-label', `Eliminar categoría ${category.name}`);
        actions.append(save, remove);
        form.append(field, actions);
        item.append(form);
        return item;
      }));
    }

    #renderChecks(selector, choices, selected) {
      const root = this.querySelector(selector);
      if (!root) return;
      const categoryField = selector === '[data-category-fields]';
      const allergenField = selector === '[data-allergen-fields]';
      root.replaceChildren(...choices.map((choice) => {
        const label = document.createElement('label');
        label.className = 'inline-flex min-h-10 cursor-pointer items-center gap-2 rounded-full bg-white px-3 text-sm ring-1 ring-on-surface/15 has-checked:bg-on-surface has-checked:text-white has-checked:ring-on-surface';
        const input = document.createElement('input');
        input.type = 'checkbox';
        input.name = categoryField ? 'categories' : allergenField ? 'allergens' : 'pairs';
        input.value = String(choice.id);
        input.className = 'size-4 accent-[#B8431C]';
        input.checked = selected.includes(Number(choice.id));
        label.append(input, text('span', '', allergenField ? `${choice.icon || ''} ${choice.name}`.trim() : choice.name));
        return label;
      }));
    }

    #appendPriceRow(kind, row = {}) {
      const list = this.querySelector(kind === 'addon' ? '[data-addon-rows]' : '[data-option-rows]');
      if (!list) return;
      const wrapper = document.createElement('div');
      wrapper.className = 'grid grid-cols-[minmax(0,1fr)_7rem_2.75rem] items-end gap-2 rounded-[14px] bg-white p-2 ring-1 ring-on-surface/10';
      wrapper.dataset.row = '';
      const nameLabel = text('label', 'flex min-w-0 flex-col gap-1 text-xs font-semibold', kind === 'addon' ? 'Nombre del extra' : 'Nombre de la opción');
      const name = document.createElement('input');
      name.type = 'text';
      name.maxLength = 100;
      name.value = row.name || '';
      name.placeholder = kind === 'addon' ? 'Ej.: Salsa de la casa' : 'Ej.: Jarra';
      name.dataset.rowName = '';
      name.className = 'h-10 w-full min-w-0 rounded-[10px] border-0 bg-surface px-2.5 text-sm font-normal ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent';
      nameLabel.append(name);
      const priceLabel = text('label', 'flex flex-col gap-1 text-xs font-semibold', 'Precio adicional');
      const price = document.createElement('input');
      price.type = 'number';
      price.min = '0';
      price.step = '0.01';
      price.inputMode = 'decimal';
      price.value = String(Number(((Number(row.price_cents) || 0) / 100).toFixed(2)));
      price.dataset.rowPrice = '';
      price.className = 'h-10 w-full rounded-[10px] border-0 bg-surface px-2 text-sm font-normal tabular-nums ring-1 ring-on-surface/15 focus:ring-2 focus:ring-accent';
      priceLabel.append(price);
      const remove = text('button', 'inline-flex size-10 items-center justify-center rounded-full text-[#8F2E10] hover:bg-[#B4441C]/10', '×');
      remove.type = 'button';
      remove.dataset.removeRow = '';
      remove.setAttribute('aria-label', 'Quitar fila');
      wrapper.append(nameLabel, priceLabel, remove);
      list.append(wrapper);
    }

    #releasePhotoPreviews() {
      this.#photos.forEach((photo) => {
        if (photo.file) URL.revokeObjectURL(photo.src);
      });
    }

    #renderPhotos(form) {
      const list = form.querySelector('[data-photo-list]');
      if (!list) return;
      list.replaceChildren(...this.#photos.map((photo) => {
        const item = document.createElement('li');
        item.className = 'relative min-w-0';
        const select = document.createElement('button');
        select.type = 'button';
        select.dataset.setCover = photo.key;
        select.setAttribute('aria-pressed', String(photo.key === this.#coverId));
        select.setAttribute('aria-label', photo.key === this.#coverId ? 'Portada del plato' : 'Elegir como portada');
        select.className = `relative block aspect-square w-full overflow-hidden rounded-[12px] bg-surface focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-accent ${photo.key === this.#coverId ? 'ring-2 ring-accent' : 'ring-1 ring-on-surface/15'}`;
        const image = document.createElement('img');
        image.src = photo.src;
        image.alt = '';
        image.loading = 'lazy';
        image.className = 'size-full object-cover';
        const badge = text('span', `absolute inset-x-1 bottom-1 truncate rounded-full px-1.5 py-0.5 text-center text-[0.625rem] font-bold text-white ${photo.key === this.#coverId ? 'bg-on-surface' : 'bg-black/45'}`, photo.key === this.#coverId ? 'Portada' : 'Elegir portada');
        select.append(image, badge);
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'absolute end-1 top-1 inline-flex size-11 items-center justify-center rounded-full bg-white text-[#8F2E10] shadow-md ring-1 ring-black/10 hover:bg-[#FFF3EF] focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-accent';
        remove.dataset.removeImage = photo.key;
        remove.setAttribute('aria-label', 'Quitar esta foto del plato');
        remove.title = 'Quitar esta foto';
        const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        icon.setAttribute('viewBox', '0 0 24 24');
        icon.setAttribute('aria-hidden', 'true');
        icon.classList.add('size-5');
        const iconPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        iconPath.setAttribute('d', 'M18 6 6 18M6 6l12 12');
        iconPath.setAttribute('fill', 'none');
        iconPath.setAttribute('stroke', 'currentColor');
        iconPath.setAttribute('stroke-linecap', 'round');
        iconPath.setAttribute('stroke-width', '2');
        icon.append(iconPath);
        remove.append(icon);
        item.append(select, remove);
        return item;
      }));
      form.querySelector('[data-photo-empty]').hidden = this.#photos.length > 0;
      form.querySelector('[data-photo-count]').textContent = `${this.#photos.length} de 5 fotos`;
      const input = form.querySelector('[data-photo-input]');
      const uploadLabel = form.querySelector('[data-photo-upload-label]');
      input.disabled = this.#photos.length >= 5;
      uploadLabel.classList.toggle('opacity-50', input.disabled);
      uploadLabel.classList.toggle('cursor-not-allowed', input.disabled);
    }

    #openEditor(dish = null) {
      const dialog = this.querySelector('[data-catalog-editor]');
      const form = this.querySelector('[data-catalog-form]');
      if (!dialog || !form) return;
      this.#photoGeneration++;
      form.reset();
      this.#releasePhotoPreviews();
      this.#nextPhotoId = 0;
      this.#photos = (dish?.photos?.length ? dish.photos : dish?.photo ? [dish.photo] : [])
        .slice(0, 5)
        .map((src, index) => ({ key: `stored:${index}`, src, file: null }));
      this.#coverId = this.#photos[0]?.key || '';
      form.elements.id.value = dish ? String(dish.id) : '';
      form.elements.name.value = dish?.name || '';
      form.elements.description.value = dish?.description || '';
      form.elements.price.value = String(Number(((Number(dish?.price_cents) || 0) / 100).toFixed(2)));
      form.elements.recommended.checked = Boolean(dish?.recommended);
      form.elements.visible.checked = !dish?.hidden;
      form.querySelector('[data-editor-title]').textContent = dish ? 'Editar plato' : 'Nuevo plato';
      this.#renderPhotos(form);
      form.querySelector('[data-addon-rows]').replaceChildren();
      form.querySelector('[data-option-rows]').replaceChildren();
      (dish?.addons || []).forEach((row) => this.#appendPriceRow('addon', row));
      (dish?.options || []).forEach((row) => this.#appendPriceRow('option', row));
      this.#renderChecks('[data-category-fields]', this.#data.categories, (dish?.categories || []).map((slug) => this.#data.categories.find((category) => category.slug === slug)?.id).filter(Boolean));
      this.#renderChecks('[data-allergen-fields]', this.#data.allergens, (dish?.allergens || []).map((item) => Number(item.id)));
      this.#renderChecks('[data-pair-fields]', this.#data.dishes.filter((item) => Number(item.id) !== Number(dish?.id)).map(({ id, name }) => ({ id, name })), dish?.pairs || []);
      const message = form.querySelector('[data-editor-error]');
      message.hidden = true;
      dialog.showModal();
      form.elements.name.focus({ preventScroll: true });
    }

    async #onChange(event) {
      if (!event.target.matches('[data-photo-input]')) return;
      const form = this.querySelector('[data-catalog-form]');
      const error = form.querySelector('[data-editor-error]');
      const dialog = this.querySelector('[data-catalog-editor]');
      const input = event.target;
      const submit = form.querySelector('button[type=submit]');
      const generation = ++this.#photoGeneration;
      const files = Array.from(input.files || []);
      const issues = [];
      input.value = '';
      error.hidden = true;
      input.disabled = true;
      submit.disabled = true;
      submit.textContent = 'Optimizando fotos…';
      try {
        for (const original of files) {
          if (generation !== this.#photoGeneration || !dialog.open) return;
          if (this.#photos.length >= 5) {
            issues.push('Puedes guardar máximo 5 fotos por plato.');
            continue;
          }
          if (!['image/jpeg', 'image/png', 'image/webp'].includes(original.type)) {
            issues.push('Usa archivos JPG, PNG o WebP.');
            continue;
          }
          if (original.size > 8 * 1024 * 1024) {
            issues.push('Cada foto debe pesar 8 MB o menos.');
            continue;
          }
          let file;
          try {
            file = await optimizePhoto(original);
          } catch {
            if (generation !== this.#photoGeneration || !dialog.open) return;
            issues.push('No se pudo procesar una imagen. Vuelve a guardarla como JPG, PNG o WebP.');
            continue;
          }
          if (generation !== this.#photoGeneration || !dialog.open) return;
          const uploadBytes = this.#photos.reduce((total, photo) => total + (photo.file?.size || 0), 0);
          if (uploadBytes + file.size > 15 * 1024 * 1024) {
            issues.push('El total de las fotos nuevas no puede superar 15 MB por carga.');
            continue;
          }
          const key = `upload:${this.#nextPhotoId++}`;
          this.#photos.push({ key, uploadKey: key.slice(7), src: URL.createObjectURL(file), file });
          if (!this.#coverId) this.#coverId = key;
        }
      } finally {
        if (generation === this.#photoGeneration) {
          submit.disabled = false;
          submit.textContent = 'Guardar plato';
          this.#renderPhotos(form);
        }
      }
      if (generation !== this.#photoGeneration || !dialog.open) return;
      if (issues.length) {
        error.textContent = [...new Set(issues)].join(' ');
        error.hidden = false;
      }
    }

    #onClick(event) {
      const target = event.target.closest('button');
      if (!target) return;
      if (target.matches('[data-new-dish]')) this.#openEditor();
      if (target.matches('[data-add-addon]')) this.#appendPriceRow('addon');
      if (target.matches('[data-add-option]')) this.#appendPriceRow('option');
      if (target.matches('[data-remove-row]')) target.closest('[data-row]')?.remove();
      if (target.matches('[data-close-editor], [data-cancel-editor]')) this.querySelector('[data-catalog-editor]')?.close();
      if (target.matches('[data-set-cover]')) {
        this.#coverId = target.dataset.setCover;
        this.#renderPhotos(this.querySelector('[data-catalog-form]'));
      }
      if (target.matches('[data-remove-image]')) {
        const photo = this.#photos.find((item) => item.key === target.dataset.removeImage);
        if (photo && this.#photos.length === 1) {
          const error = this.querySelector('[data-editor-error]');
          error.textContent = 'Cada plato debe conservar al menos una foto. Agrega otra antes de quitar esta.';
          error.hidden = false;
          return;
        }
        if (photo?.file) URL.revokeObjectURL(photo.src);
        this.#photos = this.#photos.filter((item) => item.key !== target.dataset.removeImage);
        if (this.#coverId === target.dataset.removeImage) this.#coverId = this.#photos[0]?.key || '';
        this.#renderPhotos(this.querySelector('[data-catalog-form]'));
      }
      if (target.matches('[data-edit-dish]')) {
        const dish = this.#data.dishes.find((item) => String(item.id) === target.dataset.editDish);
        if (dish) this.#openEditor(dish);
      }
      if (target.matches('[data-delete-dish]')) this.#delete(target.dataset.deleteDish);
      if (target.matches('[data-cancel-delete]')) this.querySelector('[data-delete-dialog]')?.close();
      if (target.matches('[data-confirm-delete]')) this.#confirmDelete();
      if (target.matches('[data-delete-category]')) this.#deleteCategory(target.dataset.deleteCategory);
      if (target.matches('[data-cancel-category-delete]')) this.querySelector('[data-category-delete-dialog]')?.close();
      if (target.matches('[data-confirm-category-delete]')) this.#confirmCategoryDelete();
    }

    #delete(id) {
      const dish = this.#data.dishes.find((item) => String(item.id) === String(id));
      const dialog = this.querySelector('[data-delete-dialog]');
      if (!dish || !dialog) return;
      dialog.dataset.dishId = String(dish.id);
      dialog.querySelector('[data-delete-name]').textContent = `“${dish.name}”`;
      dialog.querySelector('[data-delete-error]').hidden = true;
      dialog.showModal();
      dialog.querySelector('[data-cancel-delete]').focus({ preventScroll: true });
    }

    async #confirmDelete() {
      const dialog = this.querySelector('[data-delete-dialog]');
      const button = dialog?.querySelector('[data-confirm-delete]');
      const id = Number(dialog?.dataset.dishId) || 0;
      if (!dialog || !button || !id) return;
      const error = dialog.querySelector('[data-delete-error]');
      error.hidden = true;
      button.disabled = true;
      button.textContent = 'Eliminando…';
      try {
        await request('api.php?action=delete_dish', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id }),
        });
        dialog.close();
        await this.#load('Plato eliminado.');
        document.dispatchEvent(new CustomEvent('mesa:catalog-changed'));
      } catch (reason) {
        error.textContent = reason instanceof Error ? reason.message : 'No se pudo eliminar el plato.';
        error.hidden = false;
      } finally {
        button.disabled = false;
        button.textContent = 'Eliminar plato';
      }
    }

    #deleteCategory(id) {
      const category = this.#data.categories.find((item) => String(item.id) === String(id));
      const dialog = this.querySelector('[data-category-delete-dialog]');
      if (!category || Number(category.dish_count) > 0 || !dialog) return;
      dialog.dataset.categoryId = String(category.id);
      dialog.querySelector('[data-delete-category-name]').textContent = `“${category.name}”`;
      dialog.querySelector('[data-delete-category-error]').hidden = true;
      dialog.showModal();
      dialog.querySelector('[data-cancel-category-delete]').focus({ preventScroll: true });
    }

    async #confirmCategoryDelete() {
      const dialog = this.querySelector('[data-category-delete-dialog]');
      const button = dialog?.querySelector('[data-confirm-category-delete]');
      const id = Number(dialog?.dataset.categoryId) || 0;
      if (!dialog || !button || !id) return;
      const error = dialog.querySelector('[data-delete-category-error]');
      error.hidden = true;
      button.disabled = true;
      button.textContent = 'Eliminando…';
      try {
        await request('api.php?action=delete_category', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id }),
        });
        dialog.close();
        await this.#load();
        const status = this.querySelector('[data-category-status]');
        if (status) {
          status.dataset.error = 'false';
          status.textContent = 'Categoría eliminada.';
        }
        document.dispatchEvent(new CustomEvent('mesa:catalog-changed'));
      } catch (reason) {
        error.textContent = reason instanceof Error ? reason.message : 'No se pudo eliminar la categoría.';
        error.hidden = false;
      } finally {
        button.disabled = false;
        button.textContent = 'Eliminar categoría';
      }
    }

    async #saveCategory(form) {
      const name = form.elements.name.value.trim();
      const id = Number(form.dataset.categoryId) || 0;
      const button = form.querySelector('button[type=submit]');
      const status = this.querySelector('[data-category-status]');
      if (!name || !button || !status) return;
      status.dataset.error = 'false';
      status.textContent = 'Guardando categoría…';
      button.disabled = true;
      try {
        await request('api.php?action=save_category', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ id, name }),
        });
        if (id === 0) form.reset();
        await this.#load();
        const currentStatus = this.querySelector('[data-category-status]');
        if (currentStatus) {
          currentStatus.dataset.error = 'false';
          currentStatus.textContent = id === 0 ? 'Categoría agregada.' : 'Nombre de categoría actualizado.';
        }
        document.dispatchEvent(new CustomEvent('mesa:catalog-changed'));
      } catch (reason) {
        status.dataset.error = 'true';
        status.textContent = reason instanceof Error ? reason.message : 'No se pudo guardar la categoría.';
      } finally {
        button.disabled = false;
      }
    }

    async #onSubmit(event) {
      const categoryForm = event.target.closest('[data-category-form]');
      if (categoryForm) {
        event.preventDefault();
        await this.#saveCategory(categoryForm);
        return;
      }
      const form = event.target.closest('[data-catalog-form]');
      if (!form) return;
      event.preventDefault();
      const error = form.querySelector('[data-editor-error]');
      const button = form.querySelector('button[type=submit]');
      error.hidden = true;
      const data = new FormData(form);
      const id = Number(form.elements.id.value) || 0;
      if (!this.#photos.length) {
        error.textContent = 'Agrega al menos una foto y elige cuál será la portada.';
        error.hidden = false;
        return;
      }
      const cover = this.#photos.find((photo) => photo.key === this.#coverId);
      if (!cover) {
        error.textContent = 'Elige una de las fotos como portada.';
        error.hidden = false;
        return;
      }
      const categories = [...form.querySelectorAll('input[name=categories]:checked')].map((input) => Number(input.value));
      const allergens = [...form.querySelectorAll('input[name=allergens]:checked')].map((input) => Number(input.value));
      const pairs = [...form.querySelectorAll('input[name=pairs]:checked')].map((input) => Number(input.value));
      const rows = (selector) => [...form.querySelectorAll(selector)].map((row) => ({
        name: row.querySelector('[data-row-name]').value.trim(),
        price_cents: toCents(row.querySelector('[data-row-price]').value),
      })).filter((row) => row.name);
      data.set('id', String(id));
      data.set('price_cents', String(toCents(form.elements.price.value)));
      data.set('recommended', form.elements.recommended.checked ? '1' : '0');
      data.set('hidden', form.elements.visible.checked ? '0' : '1');
      data.set('categories', JSON.stringify(categories));
      data.set('allergens', JSON.stringify(allergens));
      data.set('pairs', JSON.stringify(pairs));
      data.set('options', JSON.stringify(rows('[data-option-rows] > div')));
      data.set('addons', JSON.stringify(rows('[data-addon-rows] > div')));
      data.set('keep_photos', JSON.stringify(this.#photos.filter((photo) => !photo.file).map((photo) => photo.src)));
      data.set('cover_photo', cover.file ? `upload:${cover.uploadKey}` : cover.src);
      this.#photos.filter((photo) => photo.file).forEach((photo) => {
        data.append(`new_photos[${photo.uploadKey}]`, photo.file, photo.file.name);
      });
      button.disabled = true;
      button.textContent = 'Guardando…';
      try {
        await request('api.php?action=save_dish', { method: 'POST', body: data });
        this.querySelector('[data-catalog-editor]').close();
        this.#releasePhotoPreviews();
        this.#photos = [];
        this.#coverId = '';
        await this.#load(id ? 'Cambios guardados en la base de datos.' : 'Plato guardado en la base de datos.');
        document.dispatchEvent(new CustomEvent('mesa:catalog-changed'));
      } catch (reason) {
        error.textContent = reason instanceof Error ? reason.message : 'No se pudo guardar el plato.';
        error.hidden = false;
      } finally {
        button.disabled = false;
        button.textContent = 'Guardar plato';
      }
    }
  }

  if (!customElements.get('db-menu-manager')) customElements.define('db-menu-manager', DbMenuManager);

  async function start() {
    if (!document.querySelector('#menu-tabs-root')) return;
    removePlaceholderChoices();
    await customElements.whenDefined('menu-tabs');
    await customElements.whenDefined('dish-sheet');
    let loading = false;
    let reloadQueued = false;
    const load = () => {
      if (document.visibilityState !== 'visible') return;
      if (loading) {
        reloadQueued = true;
        return;
      }
      loading = true;
      renderPublicMenu()
        .catch((error) => console.error('MENU: no se pudo actualizar la carta desde la base de datos.', error))
        .finally(() => {
          loading = false;
          if (reloadQueued) {
            reloadQueued = false;
            load();
          }
        });
    };
    document.addEventListener('mesa:catalog-changed', load);
    document.addEventListener('visibilitychange', load);
    window.setInterval(load, 10000);
    load();
  }

  start();
})();
