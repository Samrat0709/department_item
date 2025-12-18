"use strict";

$(function () {
  const sidebarNicescrollOpts = {
    cursoropacitymin: 0,
    cursoropacitymax: 0,
    zindex: 892
  };

  let nowLayoutClass = null;
  let sidebarNicescroll = null;

  const initSidebarSticky = () => {
    if ($("body").hasClass('layout-2')) {
      $("body.layout-2 #sidebar-wrapper").stick_in_parent({
        parent: $('body')
      }).stick_in_parent({ recalc_every: 1 });
    }
  };

  const updateSidebarNicescroll = () => {
    const interval = setInterval(() => {
      if (sidebarNicescroll) sidebarNicescroll.resize();
    }, 10);

    setTimeout(() => clearInterval(interval), 600);
  };

  const initSidebarDropdown = () => {
    if ($(".main-sidebar").length) {
      $(".main-sidebar").niceScroll(sidebarNicescrollOpts);
      sidebarNicescroll = $(".main-sidebar").getNiceScroll();

      $(".main-sidebar .sidebar-menu li a.has-dropdown").off('click').on('click', function () {
        $(this).parent().find('> .dropdown-menu').slideToggle(500, () => {
          updateSidebarNicescroll();
        });
        return false;
      });
    }
  };

  const toggleSidebarMini = (mini) => {
    const body = $('body');
    if (!mini) {
      body.removeClass('sidebar-mini');
      $(".main-sidebar").css({ overflow: 'hidden' });
      setTimeout(() => {
        $(".main-sidebar").niceScroll(sidebarNicescrollOpts);
        sidebarNicescroll = $(".main-sidebar").getNiceScroll();
      }, 500);
      $(".main-sidebar .sidebar-menu > li > ul .dropdown-title").remove();
      $(".main-sidebar .sidebar-menu > li > a").removeAttr('data-toggle data-original-title title');
      localStorage.setItem('sidebarState', 'expanded');
    } else {
      body.addClass('sidebar-mini').removeClass('sidebar-show');
      if (sidebarNicescroll) sidebarNicescroll.remove();
      sidebarNicescroll = null;

      $(".main-sidebar .sidebar-menu > li").each(function () {
        const me = $(this);
        if (me.find('> .dropdown-menu').length) {
          me.find('> .dropdown-menu').hide().prepend(`<li class="dropdown-title pt-3">${me.find('> a').text()}</li>`);
        } else {
          me.find('> a').attr({
            'data-toggle': 'tooltip',
            'data-original-title': me.find('> a').text()
          });
          $("[data-toggle='tooltip']").tooltip({ placement: 'right' });
        }
      });
      localStorage.setItem('sidebarState', 'minimized');
    }
  };

  const toggleLayout = () => {
    const w = $(window);
    const layoutClass = $('body').attr('class') || '';
    const layoutClasses = layoutClass.trim().split(' ');

    nowLayoutClass = layoutClasses.find(item => item.indexOf('layout-') !== -1);

    if (w.outerWidth() <= 1024) {
      if ($('body').hasClass('sidebar-mini')) {
        toggleSidebarMini(false);
        $('.main-sidebar').niceScroll(sidebarNicescrollOpts);
        sidebarNicescroll = $(".main-sidebar").getNiceScroll();
      }

      $("body").addClass("sidebar-gone").removeClass("layout-2 layout-3 sidebar-mini sidebar-show");
      $("body").off('click').on('click', function (e) {
        if ($(e.target).hasClass('sidebar-show') || $(e.target).hasClass('search-show')) {
          $("body").removeClass("sidebar-show search-show").addClass("sidebar-gone");
          updateSidebarNicescroll();
        }
      });

      updateSidebarNicescroll();

      if (nowLayoutClass === 'layout-3') {
        const navSecond = $(".navbar-secondary");
        const navSecondClasses = navSecond.attr('class');

        navSecond.attr('data-nav-classes', navSecondClasses).removeClass().addClass('main-sidebar');
        const mainSidebar = $(".main-sidebar");
        mainSidebar.find('.container').addClass('sidebar-wrapper').removeClass('container');
        mainSidebar.find('.navbar-nav').addClass('sidebar-menu').removeClass('navbar-nav');
        mainSidebar.find('.sidebar-menu .nav-item.dropdown.show a').click();
        mainSidebar.find('.sidebar-brand').remove();
        mainSidebar.find('.sidebar-menu').before($('<div>', {
          class: 'sidebar-brand'
        }).append($('<a>', {
          href: $('.navbar-brand').attr('href')
        }).html($('.navbar-brand').html())));

        setTimeout(() => {
          sidebarNicescroll = mainSidebar.niceScroll(sidebarNicescrollOpts).getNiceScroll();
        }, 700);

        initSidebarDropdown();
        $(".main-wrapper").removeClass("container");
      }
    } else {
      $("body").removeClass("sidebar-gone sidebar-show");
      if (nowLayoutClass) $("body").addClass(nowLayoutClass);

      const navSecond = $(".main-sidebar");
      if (nowLayoutClass === 'layout-3' && navSecond.hasClass('main-sidebar')) {
        navSecond.find(".sidebar-menu li a.has-dropdown").off('click');
        navSecond.find('.sidebar-brand').remove();
        navSecond.removeClass().addClass(navSecond.attr('data-nav-classes'));

        const mainSidebar = $(".navbar-secondary");
        mainSidebar.find('.sidebar-wrapper').addClass('container').removeClass('sidebar-wrapper');
        mainSidebar.find('.sidebar-menu').addClass('navbar-nav').removeClass('sidebar-menu');
        mainSidebar.find('.dropdown-menu').hide();
        mainSidebar.removeAttr('style tabindex data-nav-classes');
        $(".main-wrapper").addClass("container");
      } else if (nowLayoutClass === 'layout-2') {
        $("body").addClass("layout-2");
      } else {
        updateSidebarNicescroll();
      }
    }
  };

  // Restore sidebar state on page load or set default to minimized
  const sidebarState = localStorage.getItem('sidebarState');
  if (sidebarState === 'expanded') {
    toggleSidebarMini(false);
  } else {
    toggleSidebarMini(true);
  }

  initSidebarSticky();
  initSidebarDropdown();
  toggleLayout();
  $(window).resize(toggleLayout);

  // Event listeners for sidebar toggle, search toggle, etc.
  $("[data-toggle='sidebar']").click(function () {
    const body = $("body");
    const w = $(window);

    if (w.outerWidth() <= 1024) {
      body.removeClass('search-show search-gone');
      body.toggleClass('sidebar-gone sidebar-show');
      updateSidebarNicescroll();
    } else {
      body.removeClass('search-show search-gone');
      toggleSidebarMini(!body.hasClass('sidebar-mini'));
    }

    return false;
  });

  $("[data-toggle='search']").click(() => {
    const body = $("body");
    body.toggleClass('search-gone search-show');
  });

  // Initialize any remaining tooltip and popover
  $("[data-toggle='tooltip']").tooltip();
  $('[data-toggle="popover"]').popover({ container: 'body' });
});
function closePopup(e) {
  const popup = document.querySelector(`div[data-popup='${e.id}']`);
  popup.classList.remove('show');
}
function openPopup(e) {
  const popup = document.querySelector(`div[data-popup='${e.dataset.id}']`);
  popup.classList.add('show');
}

