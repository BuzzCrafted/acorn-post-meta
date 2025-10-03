<?php

namespace BuzzCrafted\AcornPostMeta;

use Illuminate\Support\Arr;
use Illuminate\Support\Collection;
use Roots\Acorn\Application;

class AcornPostMeta
{
    /**
     * The Application instance.
     */
    protected Application $app;

    /**
     * The post types configuration.
     */
    protected Collection $config;

    /**
     * Create a new Acorn Post Types instance.
     *
     * @return void
     */
    public function __construct(Application $app)
    {
        $this->app = $app;
        $this->config = Collection::make($this->app->config->get('post-meta'));

        $this->registerPostMeta();
    }

    /**
     * Make a new instance of Acorn Post Types.
     */
    public static function make(Application $app): self
    {
        return new static($app);
    }

    /**
     * Register post meta.
     */
    protected function registerPostMeta(): void
    {
        Collection::make($this->config->get('post_meta', []))
            ->each(function ($args, $post_meta) {
                register_post_meta(
                    Arr::pull($args, 'post_type'), 
                    $post_meta, 
                    $args
                );
            });
    }

    /**
     * Get registered post meta from config.
     */
    public function getPostMeta(): array
    {
        return $this->config->get('post_meta', []);
    }

}
