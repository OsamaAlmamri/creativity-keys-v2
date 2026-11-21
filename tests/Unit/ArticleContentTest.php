<?php

namespace Tests\Unit;

use App\Support\ArticleContent;
use PHPUnit\Framework\TestCase;

class ArticleContentTest extends TestCase
{
    public function test_scripts_handlers_and_dangerous_links_are_removed(): void
    {
        $clean = ArticleContent::sanitize(
            '<h2 onclick="x()">عنوان</h2><script>alert(1)</script><p style="color:red">نص <a href="javascript:alert(1)">رابط</a></p><iframe src="https://evil"></iframe>'
        );

        $this->assertStringContainsString('<h2>عنوان</h2>', $clean);
        $this->assertStringNotContainsString('script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('style', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
        $this->assertStringNotContainsString('iframe', $clean);
    }

    public function test_allowed_formatting_survives(): void
    {
        $html = '<p><strong>مهم</strong> و <em>مائل</em></p><ul><li>أولاً</li></ul><blockquote>اقتباس</blockquote><p><a href="https://example.com">رابط</a> <img src="/storage/a.webp" alt="صورة"></p>';
        $clean = ArticleContent::sanitize($html);

        foreach (['<strong>مهم</strong>', '<em>مائل</em>', '<ul><li>أولاً</li></ul>', '<blockquote>اقتباس</blockquote>', 'href="https://example.com"', 'rel="noopener noreferrer"', 'src="/storage/a.webp"'] as $fragment) {
            $this->assertStringContainsString($fragment, $clean);
        }
    }

    public function test_legacy_plain_text_becomes_escaped_paragraphs(): void
    {
        $html = ArticleContent::render("الفقرة الأولى\nسطر ثانٍ\n\nالفقرة <الثانية>");

        $this->assertSame("<p>الفقرة الأولى<br>\nسطر ثانٍ</p>\n<p>الفقرة &lt;الثانية&gt;</p>", $html);
    }
}
