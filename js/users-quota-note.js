/**
 * Users page: a note under the quota field of the "Edit account" / "New account" dialogs.
 * The quota is set by the system from the free tier and organization top-up (Billing), so a
 * value typed here does not last. The field is found by its label (the settings app's
 * translated "Quota"), the note added once per dialog.
 */
(function () {
	'use strict'
	const tr = (app, s) => (window.t ? window.t(app, s) : s)
	const label = tr('settings', 'Quota')
	const note = tr('files_accounting', 'Changes here are overwritten by the system, from the free tier and organization top-up settings (Administration → Billing).')

	function addNotes() {
		document.querySelectorAll('[role="dialog"] .user-form__item').forEach(function (item) {
			if (item.dataset.faQuotaNote) {
				return
			}
			const l = Array.prototype.find.call(item.querySelectorAll('label'), function (el) {
				return el.textContent.trim() === label
			})
			if (!l) {
				return
			}
			item.dataset.faQuotaNote = '1'
			const p = document.createElement('p')
			p.className = 'fa-quota-note'
			p.textContent = note
			p.style.cssText = 'margin: 4px 0 0; color: var(--color-text-maxcontrast); font-size: var(--font-size-small, 13px);'
			item.appendChild(p)
		})
	}

	new MutationObserver(addNotes).observe(document.body, { childList: true, subtree: true })
	addNotes()
})()
