<?php

use BenjaminHoegh\ParsedownExtended\ParsedownExtended;
use PHPUnit\Framework\TestCase;

class EmphasisTest extends TestCase
{
    protected ParsedownExtended $parsedownExtended;

    protected function setUp(): void
    {
        $this->parsedownExtended = new ParsedownExtended();
        $this->parsedownExtended->setSafeMode(true); // As we always want to support safe mode
    }

    protected function tearDown(): void
    {
        unset($this->parsedownExtended);
    }

    public function testSafeModeRendersNestedEmphasisAndEscapesUnsafeContent()
    {
        $cases = [
            '**a *b* c**' => '<p><strong>a <em>b</em> c</strong></p>',
            '**a & b**' => '<p><strong>a &amp; b</strong></p>',
            '**[link](https://example.com)**' => '<p><strong><a href="https://example.com">link</a></strong></p>',
            '**<img src=x onerror=alert(1)>**' => '<p><strong>&lt;img src=x onerror=alert(1)&gt;</strong></p>',
            '**[link](javascript:alert)**' => '<p><strong><a href="javascript%3Aalert">link</a></strong></p>',
        ];

        foreach ($cases as $markdown => $expectedHtml) {
            $this->assertSame($expectedHtml, $this->parsedownExtended->text($markdown), $markdown);
        }
    }

    public function testNestedEmphasisDoesNotAmplifySafeModeOutput()
    {
        foreach (['*', '_'] as $marker) {
            $markdown = 'x ' . str_repeat($marker, 2048) . 'a&b' . str_repeat($marker, 2048);
            $html = $this->parsedownExtended->text($markdown);

            $this->assertLessThan(20000, strlen($html), $marker);
            $this->assertStringContainsString('a&amp;b', $html);
            $this->assertStringNotContainsString('&lt;strong&gt;', $html);
        }
    }

    public function testUnsafeModePreservesNestedEmphasisRendering()
    {
        $this->parsedownExtended->setSafeMode(false);

        $this->assertSame(
            '<p><strong>a <em>b</em> &amp; <a href="https://example.com">link</a></strong></p>',
            $this->parsedownExtended->text('**a *b* & [link](https://example.com)**')
        );
    }

    public function testInlineBoldUsingAsterisks()
    {
        $markdown = "**bold**";
        $expectedHtml = "<p><strong>bold</strong></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.bold', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineBoldUsingAsterisksDisabled()
    {
        $markdown = "**bold**";
        $expectedHtml = "<p>**bold**</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.bold', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testDisabledFeatureMarkersDoNotBecomeBackslashEscapes()
    {
        $markdown = '\$ \^ \" \<br/>';
        $expectedHtml = '<p>\$ \^ \" \&lt;br/&gt;</p>';

        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineItalicUsingAsterisks()
    {
        $markdown = "*italic*";
        $expectedHtml = "<p><em>italic</em></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.italic', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineItalicUsingAsterisksDisabled()
    {
        $markdown = "*italic*";
        $expectedHtml = "<p>*italic*</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.italic', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineBoldUsingUnderscores()
    {
        $markdown = "__bold__";
        $expectedHtml = "<p><strong>bold</strong></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.bold', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineBoldUsingUnderscoresDisabled()
    {
        $markdown = "__bold__";
        $expectedHtml = "<p>__bold__</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.bold', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineItalicUsingUnderscores()
    {
        $markdown = "_italic_";
        $expectedHtml = "<p><em>italic</em></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.italic', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineItalicUsingUnderscoresDisabled()
    {
        $markdown = "_italic_";
        $expectedHtml = "<p>_italic_</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.italic', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineMark()
    {
        $markdown = "==marked==";
        $expectedHtml = "<p><mark>marked</mark></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.mark', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineMarkDisabled()
    {
        $markdown = "==marked==";
        $expectedHtml = "<p>==marked==</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.mark', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineStrikethrough()
    {
        $markdown = "~~strikethrough~~";
        $expectedHtml = "<p><del>strikethrough</del></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.strikethroughs', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineStrikethroughDisabled()
    {
        $markdown = "~~strikethrough~~";
        $expectedHtml = "<p>~~strikethrough~~</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.strikethroughs', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineInserted()
    {
        $markdown = "++inserted++";
        $expectedHtml = "<p><ins>inserted</ins></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.insertions', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineInsertedDisabled()
    {
        $markdown = "++inserted++";
        $expectedHtml = "<p>++inserted++</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.insertions', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineSuperscript()
    {
        $markdown = "X^2^";
        $expectedHtml = "<p>X<sup>2</sup></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.superscript', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineSuperscriptDisabled()
    {
        $markdown = "X^2^";
        $expectedHtml = "<p>X^2^</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.superscript', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineSubscript()
    {
        $markdown = "sub~script~";
        $expectedHtml = "<p>sub<sub>script</sub></p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.subscript', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineSubscriptDisabled()
    {
        $markdown = "sub~script~";
        $expectedHtml = "<p>sub~script~</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.subscript', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineKeystroke()
    {
        $markdown = "Press [[Ctrl]]>+[[C]] to copy";
        $expectedHtml = "<p>Press <kbd>Ctrl</kbd>&gt;+<kbd>C</kbd> to copy</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.keystrokes', true);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }

    public function testInlineKeystrokeDisabled()
    {
        $markdown = "Press [[Ctrl]]>+[[C]] to copy";
        $expectedHtml = "<p>Press [[Ctrl]]&gt;+[[C]] to copy</p>";

        $this->parsedownExtended->config()
        ->set('emphasis', true)
        ->set('emphasis.keystrokes', false);
        $result = $this->parsedownExtended->text($markdown);

        $this->assertEquals($expectedHtml, $result);
    }
}
