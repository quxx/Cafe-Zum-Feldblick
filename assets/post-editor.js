(function (data, element, plugins, dates) {
  const config = window.feldblickPostEditor;
  if (!config) return;

  function PostCanvas() {
    const post = data.useSelect(function (select) {
      const editor = select('core/editor');
      return { type: editor.getCurrentPostType(), date: editor.getEditedPostAttribute('date') };
    }, []);
    const dateRef = element.useRef(post.date);
    const refreshRef = element.useRef(function () {});

    element.useEffect(function () {
      dateRef.current = post.date;
      refreshRef.current();
    }, [post.date]);

    element.useEffect(function () {
      if (post.type !== 'post') return;
      let canvasDocument, canvasObserver;
      const nodes = [];
      function decorate() {
        if (!canvasDocument) return;
        const body = canvasDocument.querySelector('.editor-styles-wrapper');
        if (!body) return;
        const title = body.querySelector('.edit-post-visual-editor__post-title-wrapper, .editor-post-title');
        const content = body.querySelector('.is-root-container');
        if (!title || !content) return;
        body.classList.add('feldblick-post-editor');

        let header = body.querySelector('.feldblick-post-header');
        if (!header) {
          header = canvasDocument.createElement('div');
          header.className = 'feldblick-post-header';
          header.inert = true;
          header.innerHTML = config.header;
          title.parentNode.insertBefore(header, title);
          nodes.push(header);
        }
        let meta = body.querySelector('.feldblick-post-meta');
        if (!meta) {
          meta = canvasDocument.createElement('div');
          meta.className = 'feldblick-post-meta container';
          meta.inert = true;
          const back = canvasDocument.createElement('a');
          back.className = 'icon-link icon-link-hover mb-2';
          back.href = config.backUrl;
          back.textContent = '← Zurück';
          const row = canvasDocument.createElement('div');
          row.className = 'row pt-2';
          const column = canvasDocument.createElement('div');
          column.className = 'col-12';
          const date = canvasDocument.createElement('small');
          date.className = 'text-muted feldblick-post-date';
          column.appendChild(date);
          row.appendChild(column);
          meta.append(back, row);
          title.parentNode.insertBefore(meta, title);
          nodes.push(meta);
        }
        const date = meta.querySelector('.feldblick-post-date');
        const formatted = dates.dateI18n(config.dateFormat, dateRef.current || undefined);
        if (date.textContent !== formatted) date.textContent = formatted;
        if (!body.querySelector('.feldblick-post-footer')) {
          const footer = canvasDocument.createElement('div');
          footer.className = 'feldblick-post-footer';
          footer.inert = true;
          footer.innerHTML = config.footer;
          content.parentNode.insertBefore(footer, content.nextSibling);
          nodes.push(footer);
        }
      }
      refreshRef.current = decorate;
      function connect() {
        const iframe = document.querySelector('iframe[name="editor-canvas"]');
        const next = iframe ? iframe.contentDocument : document;
        if (!next || !next.querySelector('.editor-styles-wrapper')) return;
        if (next !== canvasDocument) {
          if (canvasObserver) canvasObserver.disconnect();
          canvasDocument = next;
          canvasObserver = new MutationObserver(decorate);
          canvasObserver.observe(next.body, { childList: true, subtree: true });
        }
        decorate();
      }
      const observer = new MutationObserver(connect);
      observer.observe(document.body, { childList: true, subtree: true });
      // The iframe document becomes available after the element is inserted.
      document.addEventListener('load', connect, true);
      connect();
      return function () {
        observer.disconnect();
        if (canvasObserver) canvasObserver.disconnect();
        document.removeEventListener('load', connect, true);
        nodes.forEach(function (node) { node.remove(); });
        const canvas = canvasDocument && canvasDocument.querySelector('.editor-styles-wrapper');
        if (canvas) canvas.classList.remove('feldblick-post-editor');
        refreshRef.current = function () {};
      };
    }, [post.type]);
    return null;
  }
  plugins.registerPlugin('feldblick-post-canvas', { render: PostCanvas });
})(wp.data, wp.element, wp.plugins, wp.date);
