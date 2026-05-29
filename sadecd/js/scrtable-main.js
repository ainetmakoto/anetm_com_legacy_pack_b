'use strict';

document.addEventListener('DOMContentLoaded', function() {
  // 初期処理
  function init() {
    fixTableHeader();
  }

  // 初期処理 呼び出し
  init();
});

// スクロールするテーブルのヘッダ列固定処理
const fixTableHeader = function() {
  const $scrollTable = $('[data-scrollTable]');

  function init() {
    $.each($scrollTable, function(i, elm) {
      if(checkScroll(elm)) {
        const $wrapper = $(elm).parent(),
              copyTable_width = copyHeader(elm) - 1;

        $(elm).addClass('-scroll');
        $wrapper.css('margin-left', copyTable_width + 'px');
      }
    });
  }

  function checkScroll(elm) {
    const $wrapper = $(elm).parent(),
          wrapper_width = $wrapper.innerWidth(),
          table_width = $(elm).outerWidth();

    if(table_width > wrapper_width) {
      return true;
    }
    return false;
  }

  function copyHeader(elm) {
    const table_class = $(elm).attr('class'),
          $thead = $(elm).find('thead'),
          $tbody = $(elm).find('tbody');

    let $dom_table = $('<table></table>', {
          'class': table_class,
          'data-copyTable': '',
          'aria-hidden': 'true'
        }),
        $dom_thead = $('<thead></thead>'),
        $dom_tbody = $('<tbody></tbody');

    if($thead.length > 0) {
      const $tr = $thead.find('tr');
      $.each($tr, function(i, elm) {
        const $dom_tr = $('<tr></tr>');
        $(elm).find(':first-child').clone().appendTo($dom_tr);
        $dom_thead.append($dom_tr);
      });
    }

    if($tbody.length > 0) {
      const $tr = $tbody.find('tr');
      $.each($tr, function(i, elm) {
        const $dom_tr = $('<tr></tr>');
        $(elm).find(':first-child').clone().appendTo($dom_tr);
        $dom_tbody.append($dom_tr);
      });

      const copyTable = $dom_table.append($dom_thead).append($dom_tbody).addClass('-copy');
      $(elm).parent().after(copyTable);

      return copyTable.outerWidth();
    }
  }

  function resizeScrollArea(elm) {
    const $copyTable = $('[data-copyTable]');

    $.each($copyTable, function(i, elm) {
      const copyTable_width = $(elm).outerWidth() - 1;
      $(elm).prev().css('margin-left', copyTable_width + 'px');
    });
  }

  $(window).on('resize', function(){
    $.each($scrollTable, function(i, elm) {
      if($(elm).hasClass('-scroll')) {
        resizeScrollArea(elm);
      }
    });
  });

  if($scrollTable.length > 0) {
    init();
  }
}