(function () {
	// your existing burger open/close code stays as-is...
	$('.menu-btn').click(function () {
		$('.fullpage-menu').toggleClass('show');
		if ($('.fullpage-menu').hasClass('show')) {
			$('.header').fadeOut('slow');
			$('.-fp-logo').fadeIn('slow');
		} else {
			$('.header').fadeIn('slow');
			$('.-fp-logo').fadeOut('slow');
			// Reset drilldown on close
			const rootList = document.querySelector(
				'.fullpage-menu ul.menu-wrapper'
			);
			const panel = document.querySelector(
				'.fullpage-menu .drilldown-panel'
			);
			if (panel && rootList) {
				panel.style.display = 'none';
				rootList.classList.remove('is-hidden');
				// Keep back button, clear submenu items
				while (panel.children.length > 1) {
					panel.removeChild(panel.lastElementChild);
				}
			}
		}

		if (!$('.menu-btn').hasClass('animate')) {
			$(this).addClass('animate').removeClass('animate-reverse');
			$('body').addClass('disable-scroll');
		} else {
			$(this).addClass('animate-reverse').removeClass('animate');
			$('body').removeClass('disable-scroll');
		}
	});

	// Submenu: inject chevron button; keep link clickable
	jQuery(document).ready(function ($) {
		// Pick the correct wrapper for your menu:
		const menuRoot =
			document.querySelector('.primary-menu') ||
			document.querySelector('.main-navigation .menu') ||
			document.querySelector('.fullpage-menu ul') ||
			document.querySelector('.menu');

		if (!menuRoot) return;

		const parents = menuRoot.querySelectorAll('.menu-item-has-children');
		let uid = 0;

		parents.forEach(function (li) {
			const link = li.querySelector(':scope > a');
			const submenu = li.querySelector(':scope > .sub-menu');
			if (!link || !submenu) return;

			// Ensure submenu has an ID for aria-controls
			if (!submenu.id) submenu.id = 'submenu-' + ++uid;

			// Create the toggle button with an inline SVG chevron
			const btn = document.createElement('button');
			btn.className = 'submenu-toggle';
			btn.type = 'button';
			btn.setAttribute('aria-label', 'Toggle submenu');
			btn.setAttribute('aria-controls', submenu.id);
			btn.setAttribute('aria-expanded', 'false');
			btn.innerHTML = `
		  <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
			<path d="M9 6l6 6-6 6" fill="none" stroke="currentColor" stroke-width="2"
				  stroke-linecap="round" stroke-linejoin="round"></path>
		  </svg>
		`;

			// Insert button immediately after the link
			link.insertAdjacentElement('afterend', btn);

			// Drill-down: clicking the chevron shows only this submenu with a back button
			btn.addEventListener('click', function (e) {
				e.preventDefault();
				e.stopPropagation();

				// Hide the main menu list and show a panel with a back control
				const rootList = menuRoot; // ul.menu-wrapper
				if (!rootList) return;

				// Build a drilldown panel if not present; append as sibling to rootList
				let panel = rootList.parentElement.querySelector(
					':scope > .drilldown-panel'
				);
				if (!panel) {
					panel = document.createElement('ul');
					panel.className = 'drilldown-panel';

					// Back item
					const backItem = document.createElement('li');
					backItem.className = 'menu-item menu-back';
					const backBtn = document.createElement('button');
					backBtn.type = 'button';
					backBtn.setAttribute('aria-label', 'Back');
					backBtn.innerHTML = `
					  <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" focusable="false" style="height:26px;width:auto;display:block;">
					    <path d="M15 6l-6 6 6 6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
					  </svg>
					`;
					backBtn.addEventListener('click', function () {
						// Clear submenu items but keep the back button
						while (panel.children.length > 1) {
							panel.removeChild(panel.lastElementChild);
						}
						panel.style.display = 'none';
						rootList.classList.remove('is-hidden');
					});
					backItem.appendChild(backBtn);
					panel.appendChild(backItem);

					// Attach once after the root list
					rootList.insertAdjacentElement('afterend', panel);
				}

				// Populate panel with current submenu items (fresh each time)
				const existingBack = panel.querySelector(':scope > .menu-back');
				// Remove any existing submenu items (preserve back item)
				while (panel.children.length > 1) {
					panel.removeChild(panel.lastElementChild);
				}
				const items = submenu.cloneNode(true).children;
				Array.from(items).forEach(function (child) {
					panel.appendChild(child);
				});

				rootList.classList.add('is-hidden');
				panel.style.display = 'block';
				btn.setAttribute('aria-expanded', 'true');
			});
		});

		// Optional: close other open siblings (accordion)
		function closeSiblings(activeLi) {
			const siblings = activeLi.parentElement
				? activeLi.parentElement.children
				: [];
			for (const sib of siblings) {
				if (
					sib !== activeLi &&
					sib.classList &&
					sib.classList.contains('submenu-open')
				) {
					sib.classList.remove('submenu-open');
					const t = sib.querySelector(':scope > .submenu-toggle');
					if (t) t.setAttribute('aria-expanded', 'false');
				}
			}
		}
	});
})();
