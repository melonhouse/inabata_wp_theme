/**
 * News edit screen ("ニュース設定" box): the tag list offers only the tags of the chosen
 * category. A tag of the other category that was selected is cleared.
 * window.inabataNewsTerms = { categories: { termId: slug }, tags: { termId: categorySlug } }
 * (inc/news.php). Saving checks the same rule on the server.
 */
(() => {
  const terms = window.inabataNewsTerms;
  if (!terms) return;

  const CATEGORY_INPUTS = '[data-key="field_inabata_news_category"] input[type="radio"]';
  const TAG_FIELD = '[data-key="field_inabata_news_tag"]';

  const update = () => {
    const field = document.querySelector(TAG_FIELD);
    if (!field) return;
    const checked = document.querySelector(`${CATEGORY_INPUTS}:checked`);
    const category = checked ? terms.categories[checked.value] : null;

    field.querySelectorAll('li[data-id]').forEach((item) => {
      const allowed = category !== null && terms.tags[item.dataset.id] === category;
      item.hidden = !allowed;
      item.style.display = allowed ? '' : 'none'; // ACF's list CSS overrides [hidden]
      const input = item.querySelector('input');
      if (!allowed && input && input.checked) {
        input.checked = false;
        input.closest('label')?.classList.remove('selected');
      }
    });

    let note = field.querySelector('[data-inabata-tag-note]');
    if (!note) {
      note = document.createElement('p');
      note.dataset.inabataTagNote = '';
      note.className = 'description';
      field.querySelector('.acf-input')?.append(note);
    }
    note.textContent = category === null ? '先にカテゴリーを選んでください。' : '';
    note.style.display = category === null ? '' : 'none';
  };

  document.addEventListener('change', (event) => {
    if (event.target.matches(CATEGORY_INPUTS)) update();
  });
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', update);
  } else {
    update();
  }
  // the block editor may render the meta boxes after load
  if (window.acf && typeof window.acf.addAction === 'function') window.acf.addAction('ready', update);
})();
