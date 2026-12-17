<?php

namespace dokuwiki\plugin\elasticsearch\test;

use dokuwiki\plugin\elasticsearch\gui\Results;
use dokuwiki\plugin\elasticsearch\QueryParser;
use DokuWikiTest;

/**
 * Results tests for the elasticsearch plugin
 *
 * @group plugin_elasticsearch
 * @group plugins
 */
class ResultsTest extends DokuWikiTest
{
    protected $pluginsEnabled = ['elasticsearch'];

    /**
     * Render a result list with one hit for an existing page
     *
     * @return string
     */
    protected function renderHit(): string
    {
        saveWikiText('wiki:hit', 'content', 'created');

        $results = [
            'hits' => [
                'total' => ['value' => 1],
                'hits' => [
                    ['_source' => ['uri' => 'wiki:hit', 'title' => 'Hit', 'user' => 'testuser']],
                ],
            ],
        ];

        return (new Results($results, new QueryParser('hit', [])))->render();
    }

    /**
     * The author is shown by default
     */
    public function testAuthorShown()
    {
        $this->assertStringContainsString('class="author"', $this->renderHit());
    }

    /**
     * The author is hidden when disableAuthor is set
     */
    public function testAuthorDisabled()
    {
        global $conf;
        $conf['plugin']['elasticsearch']['disableAuthor'] = 1;

        $this->assertStringNotContainsString('class="author"', $this->renderHit());
    }
}
