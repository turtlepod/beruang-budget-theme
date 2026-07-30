/* Beruang Theme – theme scripts */
'use strict';

( function () {
	// F-11: detect reduced-motion preference once and share across all animation paths.
	const reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	// F-5: in-page status notice used instead of window.alert().
	function showInstallNotice( trigger, message ) {
		let notice = trigger.parentNode && trigger.parentNode.querySelector( '.beruang-install-notice' );
		if ( ! notice ) {
			notice = document.createElement( 'p' );
			notice.className = 'beruang-install-notice';
			notice.setAttribute( 'role', 'status' );
			notice.setAttribute( 'aria-live', 'polite' );
			notice.style.cssText = 'margin:8px 0 0;font-size:.875rem;color:var(--bbt-text-muted,rgba(255,255,255,.6))';
			if ( trigger.parentNode ) {
				trigger.parentNode.insertBefore( notice, trigger.nextSibling );
			} else {
				document.body.appendChild( notice );
			}
		}
		notice.textContent = message;
		clearTimeout( notice._clearTimer );
		notice._clearTimer = setTimeout( function () {
			notice.textContent = '';
		}, 7000 );
	}

	function initPwaInstallTrigger() {
		const triggers = Array.from( document.querySelectorAll( '.beruang-install-app-btn,[data-beruang-install-app]' ) );

		if ( ! triggers.length ) {
			return;
		}

		const isStandalone =
			window.matchMedia( '(display-mode: standalone)' ).matches ||
			window.navigator.standalone === true;

		if ( isStandalone ) {
			triggers.forEach( ( trigger ) => ( trigger.hidden = true ) );
			return;
		}

		let deferredPrompt = null;

		function setTriggerState( canInstall ) {
			triggers.forEach( ( trigger ) => {
				trigger.classList.toggle( 'is-ready', canInstall );
				trigger.setAttribute( 'aria-disabled', canInstall ? 'false' : 'true' );
				trigger.setAttribute( 'title', canInstall ? '' : 'If install prompt does not appear, use your browser menu to install this app.' );

				if ( trigger.tagName === 'BUTTON' ) {
					trigger.disabled = ! canInstall;
				}
			} );
		}

		setTriggerState( false );

		window.addEventListener( 'beforeinstallprompt', function ( event ) {
			event.preventDefault();
			deferredPrompt = event;
			setTriggerState( true );
		} );

		window.addEventListener( 'appinstalled', function () {
			deferredPrompt = null;
			setTriggerState( false );
		} );

		triggers.forEach( ( trigger ) => {
			trigger.addEventListener( 'click', function ( event ) {
				if ( ! deferredPrompt ) {
					event.preventDefault();
					// F-5: replaced window.alert() with an accessible in-page notice.
					showInstallNotice( trigger, 'To install, use your browser menu → Apps → Install this site as an app.' );
					return;
				}

				event.preventDefault();
				deferredPrompt.prompt();
				deferredPrompt.userChoice.then( function () {
					deferredPrompt = null;
					setTriggerState( false );
				} );
			} );
		} );
	}

	initPwaInstallTrigger();

	/**
	 * Initialise a single tab group.
	 *
	 * @param {HTMLElement}       navEl     Element containing .beruang-tab buttons (data-tabs-nav).
	 * @param {HTMLElement|null}  contentEl Element containing .beruang-tab-panel sections (data-tabs-content).
	 */
	function initTabGroup( navEl, contentEl ) {
		const tabs = Array.from( navEl.querySelectorAll( '.beruang-tab' ) );
		const panels = Array.from( contentEl ? contentEl.querySelectorAll( '.beruang-tab-panel' ) : [] );

		if ( ! tabs.length || ! panels.length ) return;

		const swipeContainer = ( contentEl && contentEl.dataset.swipeTabs === 'true' ) ? contentEl : null;
		const tabOrder = tabs.map( ( tab ) => tab.dataset.tab );
		const indicator = navEl.querySelector( '.beruang-tab-indicator' );
		const strip = swipeContainer ? swipeContainer.querySelector( '.beruang-tabs-strip' ) : null;
		let indicatorReady = false;
		let stripReady = false;

		function positionIndicator( tabId, instant = false ) {
			if ( ! indicator ) return;
			const activeTab = tabs.find( ( t ) => t.dataset.tab === tabId );
			if ( ! activeTab ) return;
			if ( ! indicatorReady || instant ) {
				indicator.style.transition = 'none';
			}
			indicator.style.width = activeTab.offsetWidth + 'px';
			indicator.style.transform = 'translateX(' + activeTab.offsetLeft + 'px)';
			if ( ! indicatorReady || instant ) {
				indicator.getBoundingClientRect();
				indicator.style.transition = '';
				indicatorReady = true;
			}
		}

		function getPanelWidth() {
			const gap = strip ? ( parseFloat( getComputedStyle( strip ).columnGap ) || 0 ) : 0;
			return ( swipeContainer ? swipeContainer.getBoundingClientRect().width : 0 ) + gap;
		}

		// F-2 + F-4: fixed CSS variable name (--bbt-transition) and switched from
		// margin-left to transform so sliding runs on the compositor thread.
		function slideStrip( tabId, instant = false ) {
			if ( ! strip ) return;
			const idx = tabOrder.indexOf( tabId );
			const panelW = getPanelWidth();
			if ( ! stripReady || instant ) {
				strip.style.transition = 'none';
			} else {
				strip.style.transition = 'transform var(--bbt-transition)';
			}
			strip.style.transform = 'translateX(' + ( -idx * panelW ) + 'px)';
			if ( ! stripReady ) {
				strip.getBoundingClientRect();
				stripReady = true;
			}
		}

		function updateContentHeight( tabId, instant = false ) {
			if ( ! swipeContainer ) return;
			const activePanel = panels.find( ( p ) => p.dataset.panel === tabId );
			if ( ! activePanel ) return;
			if ( instant ) {
				swipeContainer.style.transition = 'none';
				swipeContainer.style.height = activePanel.scrollHeight + 'px';
				swipeContainer.getBoundingClientRect();
				swipeContainer.style.transition = '';
			} else {
				swipeContainer.style.height = activePanel.scrollHeight + 'px';
			}
		}

		if ( window.ResizeObserver ) {
			const ro = new ResizeObserver( () => {
				const active = tabs.find( ( t ) => t.classList.contains( 'is-active' ) );
				if ( active ) updateContentHeight( active.dataset.tab, true );
			} );
			panels.forEach( ( p ) => ro.observe( p ) );

			// Store observer on the container so it can be disconnected if tab
			// groups are ever dynamically added/removed (e.g., SPA navigation).
			if ( swipeContainer ) {
				swipeContainer._resizeObserver = ro;
			}
		}

		function activateTab( tabId, shouldFocus = false ) {
			if ( ! tabOrder.includes( tabId ) ) return;

			tabs.forEach( ( tab ) => {
				const isActive = tab.dataset.tab === tabId;
				tab.classList.toggle( 'is-active', isActive );
				tab.setAttribute( 'aria-selected', isActive ? 'true' : 'false' );
				tab.setAttribute( 'tabindex', isActive ? '0' : '-1' );

				if ( isActive && shouldFocus ) {
					tab.focus();
				}
			} );

			panels.forEach( ( panel ) => {
				const isActive = panel.dataset.panel === tabId;
				panel.classList.toggle( 'is-active', isActive );
				panel.setAttribute( 'aria-hidden', isActive ? 'false' : 'true' );
			} );

			document.dispatchEvent( new CustomEvent( 'beruang-tab-activated', { detail: { tab: tabId } } ) );
			// F-11: pass reduceMotion as instant=true to skip transitions for motion-sensitive users.
			positionIndicator( tabId, reduceMotion );
			updateContentHeight( tabId, true );
			slideStrip( tabId, reduceMotion );

			if ( window.location.hash.slice( 1 ) !== tabId ) {
				history.replaceState( null, '', '#' + tabId );
			}
		}

		function moveToAdjacentTab( currentTabId, direction, shouldFocus = true ) {
			const currentIndex = tabOrder.indexOf( currentTabId );
			if ( currentIndex < 0 ) return;
			const nextIndex = Math.max( 0, Math.min( tabOrder.length - 1, currentIndex + direction ) );
			activateTab( tabOrder[ nextIndex ], shouldFocus );
		}

		tabs.forEach( ( tab ) => {
			tab.addEventListener( 'click', function () {
				activateTab( tab.dataset.tab );
			} );

			tab.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'ArrowRight' || event.key === 'ArrowLeft' ) {
					event.preventDefault();
					moveToAdjacentTab( tab.dataset.tab, event.key === 'ArrowRight' ? 1 : -1 );
				}

				if ( event.key === 'Home' ) {
					event.preventDefault();
					activateTab( tabOrder[ 0 ], true );
				}

				if ( event.key === 'End' ) {
					event.preventDefault();
					activateTab( tabOrder[ tabOrder.length - 1 ], true );
				}
			} );
		} );

		// Only respond to hash changes that belong to this group.
		window.addEventListener( 'hashchange', function () {
			const hash = window.location.hash ? window.location.hash.slice( 1 ) : '';
			if ( tabOrder.includes( hash ) ) {
				activateTab( hash );
			}
		} );

		if ( swipeContainer ) {
			let startX = null;
			let startY = null;
			let dragging = false;
			let activeIndexAtStart = 0;

			// Attach touch events to the container, not document, so multiple groups don't interfere.
			swipeContainer.addEventListener( 'touchstart', function ( event ) {
				const touch = event.changedTouches[ 0 ];
				startX = touch.clientX;
				startY = touch.clientY;
				dragging = false;
				activeIndexAtStart = tabOrder.indexOf(
					( tabs.find( ( t ) => t.classList.contains( 'is-active' ) ) || tabs[ 0 ] ).dataset.tab
				);
				if ( strip ) strip.style.transition = 'none';
			}, { passive: true } );

			swipeContainer.addEventListener( 'touchmove', function ( event ) {
				if ( startX === null ) return;
				const touch = event.changedTouches[ 0 ];
				const dx = touch.clientX - startX;
				const dy = touch.clientY - startY;

				if ( ! dragging ) {
					if ( Math.abs( dx ) < 5 ) return;
					if ( Math.abs( dy ) >= Math.abs( dx ) ) {
						startX = null;
						return;
					}
					dragging = true;
				}

				event.preventDefault();

				const panelW = getPanelWidth();
				const basePx = -activeIndexAtStart * panelW;
				const min = -( tabOrder.length - 1 ) * panelW;
				const clamped = Math.max( min, Math.min( 0, basePx + dx ) );
				// F-4: use transform instead of margin-left to avoid layout reflow.
				if ( strip ) strip.style.transform = 'translateX(' + clamped + 'px)';
			}, { passive: false } );

			swipeContainer.addEventListener( 'touchend', function ( event ) {
				if ( ! dragging ) {
					startX = null;
					startY = null;
					return;
				}
				const dx = event.changedTouches[ 0 ].clientX - startX;
				startX = null;
				startY = null;
				dragging = false;

				if ( Math.abs( dx ) >= 40 ) {
					const direction = dx < 0 ? 1 : -1;
					const nextIndex = Math.max( 0, Math.min( tabOrder.length - 1, activeIndexAtStart + direction ) );
					activateTab( tabOrder[ nextIndex ] );
				} else {
					if ( strip ) {
						strip.style.transition = 'transform var(--bbt-transition)';
						strip.style.transform = 'translateX(' + ( -activeIndexAtStart * getPanelWidth() ) + 'px)';
					}
				}
			}, { passive: true } );
		}

		// Initial activation: prefer URL hash if it belongs to this group.
		const initialHash = window.location.hash ? window.location.hash.slice( 1 ) : '';
		activateTab( tabOrder.includes( initialHash ) ? initialHash : tabOrder[ 0 ] );

		// F-13: debounce resize to avoid firing on every pixel during virtual-keyboard show/hide.
		let resizeTimer;
		window.addEventListener( 'resize', function () {
			clearTimeout( resizeTimer );
			resizeTimer = setTimeout( function () {
				const active = tabs.find( ( t ) => t.classList.contains( 'is-active' ) );
				if ( active ) {
					positionIndicator( active.dataset.tab, true );
					slideStrip( active.dataset.tab, true );
					updateContentHeight( active.dataset.tab, true );
				}
			}, 100 );
		} );
	}

	/**
	 * Discover all tab groups on the page (via data-tabs-nav) and initialise each.
	 */
	function initTabs() {
		document.querySelectorAll( '[data-tabs-nav]' ).forEach( function ( navEl ) {
			const groupId = navEl.dataset.tabsNav;
			const contentEl = groupId
				? document.querySelector( '[data-tabs-content="' + groupId + '"]' )
				: null;
			initTabGroup( navEl, contentEl );
		} );
	}

	initTabs();

	const hamburger = document.getElementById( 'site-hamburger' );
	const drawer    = document.getElementById( 'site-drawer' );
	const overlay   = document.getElementById( 'site-drawer-overlay' );
	const closeBtn  = document.getElementById( 'site-drawer-close' );
	let previousFocusedElement = null;

	if ( ! hamburger || ! drawer || ! overlay ) return;

	function openDrawer() {
		previousFocusedElement = document.activeElement;
		drawer.classList.add( 'is-open' );
		overlay.classList.add( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'false' );
		overlay.setAttribute( 'aria-hidden', 'false' );
		hamburger.setAttribute( 'aria-expanded', 'true' );
		document.body.classList.add( 'is-drawer-open' );
		if ( closeBtn ) {
			closeBtn.focus();
		} else {
			drawer.focus();
		}
	}

	function closeDrawer() {
		drawer.classList.remove( 'is-open' );
		overlay.classList.remove( 'is-open' );
		drawer.setAttribute( 'aria-hidden', 'true' );
		overlay.setAttribute( 'aria-hidden', 'true' );
		hamburger.setAttribute( 'aria-expanded', 'false' );
		document.body.classList.remove( 'is-drawer-open' );
		if ( previousFocusedElement && typeof previousFocusedElement.focus === 'function' ) {
			previousFocusedElement.focus();
			return;
		}
		hamburger.focus();
	}

	hamburger.addEventListener( 'click', openDrawer );
	overlay.addEventListener( 'click', closeDrawer );
	closeBtn && closeBtn.addEventListener( 'click', closeDrawer );

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Tab' && drawer.classList.contains( 'is-open' ) ) {
			const focusable = drawer.querySelectorAll( 'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])' );
			if ( ! focusable.length ) {
				e.preventDefault();
				drawer.focus();
				return;
			}
			const first = focusable[ 0 ];
			const last = focusable[ focusable.length - 1 ];

			if ( e.shiftKey && document.activeElement === first ) {
				e.preventDefault();
				last.focus();
			} else if ( ! e.shiftKey && document.activeElement === last ) {
				e.preventDefault();
				first.focus();
			}
		}

		if ( e.key === 'Escape' && drawer.classList.contains( 'is-open' ) ) {
			closeDrawer();
		}
	} );
}() );
