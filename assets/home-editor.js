(function (blocks, element, editor, components, serverSideRender) {
  const el = element.createElement;
  const Preview = serverSideRender.default || serverSideRender;
  blocks.registerBlockType('feldblick/home-preview', {
    apiVersion: 3,
    title: 'Startseite: geschützte Vorschau',
    icon: 'visibility', category: 'theme',
    attributes: { kind: { type: 'string', enum: ['top', 'hours', 'posts', 'menu', 'contact-button', 'footer'] } },
    supports: { html: false, inserter: false, reusable: false },
    edit: function (props) {
      const previewRef = element.useRef(null);
      element.useEffect(function () {
        if (props.attributes.kind !== 'top' || !previewRef.current) return;
        const root = previewRef.current;
        const view = root.ownerDocument.defaultView;
        const motion = view.matchMedia('(prefers-reduced-motion: reduce)');
        let video;
        function updatePlayback() {
          if (!video) return;
          video.muted = true;
          video.autoplay = !motion.matches;
          if (motion.matches) video.pause();
          else {
            const playback = video.play();
            if (playback) playback.catch(function () {});
          }
        }
        function connectVideo() {
          const next = root.querySelector('#hero-video');
          if (next === video) return;
          if (video) video.removeEventListener('loadeddata', updatePlayback);
          video = next;
          if (video) {
            video.addEventListener('loadeddata', updatePlayback);
            updatePlayback();
          }
        }
        const observer = new view.MutationObserver(connectVideo);
        observer.observe(root, { childList: true, subtree: true });
        motion.addEventListener('change', updatePlayback);
        connectVideo();
        return function () {
          observer.disconnect();
          motion.removeEventListener('change', updatePlayback);
          if (video) {
            video.removeEventListener('loadeddata', updatePlayback);
            video.pause();
          }
        };
      }, [props.attributes.kind]);
      return el('div', editor.useBlockProps({ className: 'feldblick-home-preview', ref: previewRef }),
        el(components.Disabled, {}, el(Preview, { block: 'feldblick/home-preview', attributes: props.attributes, httpMethod: 'POST' })));
    },
    save: () => null
  });
})(wp.blocks, wp.element, wp.blockEditor, wp.components, wp.serverSideRender);
