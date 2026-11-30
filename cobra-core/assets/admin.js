/* Cobra Core · galería de álbumes en el panel */
jQuery(function ($) {
  $('[data-cobra-galeria]').each(function () {
    var caja = $(this), input = caja.find('input[type=hidden]'), lista = caja.find('.cobra-galeria-lista'), marco;
    function guardar() {
      input.val(lista.children().map(function () { return $(this).data('id'); }).get().join(','));
    }
    lista.sortable({ update: guardar });
    lista.on('click', '.cobra-quitar', function () { $(this).parent().remove(); guardar(); });
    caja.find('.cobra-elegir').on('click', function (e) {
      e.preventDefault();
      if (!marco) {
        marco = wp.media({ title: 'Elegir fotos del álbum', button: { text: 'Agregar al álbum' }, library: { type: 'image' }, multiple: 'add' });
        marco.on('select', function () {
          marco.state().get('selection').each(function (a) {
            a = a.toJSON();
            if (lista.find('[data-id="' + a.id + '"]').length) return;
            var url = (a.sizes && a.sizes.thumbnail) ? a.sizes.thumbnail.url : a.url;
            lista.append($('<li>').attr('data-id', a.id).data('id', a.id)
              .append($('<img>').attr({ src: url, alt: '' }))
              .append('<button type="button" class="cobra-quitar" aria-label="Quitar">×</button>'));
          });
          guardar();
        });
      }
      marco.open();
    });
  });
});
