<?php

declare(strict_types=1);

namespace OCA\FilesAccounting\Listener;

use OCA\FilesAccounting\AppInfo\Application;
use OCP\EventDispatcher\Event;
use OCP\EventDispatcher\IEventListener;
use OCP\Util;

/**
 * Users page (Administration -> Accounts): a note under the quota field of the account
 * dialogs. This app sets every user's native quota from the free tier and the
 * organization top-up (StorageService::syncUserQuota, every Stats run on the master),
 * so a quota typed there is overwritten - say so where it is typed.
 *
 * @implements IEventListener<Event>
 */
class UsersPageListener implements IEventListener {
	public function handle(Event $event): void {
		Util::addScript(Application::APP_ID, 'users-quota-note');
		Util::addTranslations(Application::APP_ID);
	}
}
