<?php

namespace UTR\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class Application {

	/**
	 * Service Container.
	 *
	 * @var ServiceContainer
	 */
	protected ServiceContainer $container;

	/**
	 * Module Manager.
	 *
	 * @var ModuleManager
	 */
	protected ModuleManager $modules;

	/**
	 * Config.
	 *
	 * @var Config
	 */
	protected Config $config;

	/**
	 * Loader.
	 *
	 * @var Loader
	 */
	protected Loader $loader;

	/**
	 * Boot the application.
	 */
	public function boot(): void {

		$this->container = new ServiceContainer();

		$this->config = new Config();

		$this->loader = new Loader();

		$this->modules = new ModuleManager();

        echo 'Application Boot Success';

	}
}