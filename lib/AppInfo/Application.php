<?php

declare(strict_types=1);

namespace OCA\FilesAccounting\AppInfo;

use OCA\FilesAccounting\Listener\UsersPageListener;
use OCA\FilesAccounting\Notification\Notifier;
use OCP\AppFramework\App;
use OCP\AppFramework\Bootstrap\IBootContext;
use OCP\AppFramework\Bootstrap\IBootstrap;
use OCP\AppFramework\Bootstrap\IRegistrationContext;

class Application extends App implements IBootstrap {
	public const APP_ID = 'files_accounting';

	public function __construct(array $urlParams = []) {
		parent::__construct(self::APP_ID, $urlParams);
	}

	public function register(IRegistrationContext $context): void {
		$context->registerNotifierService(Notifier::class);
		// Users page: note under the quota field. The settings app's own event, by name: its
		// class may not be loadable yet at registration, and an event never fired costs nothing.
		$context->registerEventListener('OCA\\Settings\\Events\\BeforeTemplateRenderedEvent', UsersPageListener::class);
	}

	public function boot(IBootContext $context): void {
	}
}
