<?php

namespace App;

use DOMDocument;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\ValidationException;

class FaqItem extends Model
{
    const MAX_QUESTION_LENGTH = 500;

    protected $table = 'faq_items';

    protected $fillable = [
        'entity_type',
        'entity_id',
        'locale',
        'question',
        'answer',
        'sort_order',
        'is_active',
    ];

    /**
     * Return FAQ records grouped by locale for an admin form.
     *
     * @param string $entityType
     * @param int $entityId
     * @return array
     */
    public static function groupedForEntity($entityType, $entityId)
    {
        $items = self::query()
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->orderBy('locale')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $grouped = [];
        foreach ($items as $item) {
            $grouped[$item->locale][] = $item;
        }

        return $grouped;
    }

    /**
     * Return only records that are safe to display on the public site.
     *
     * @param string $entityType
     * @param int $entityId
     * @param string $locale
     * @return \Illuminate\Support\Collection
     */
    public static function activeForEntity($entityType, $entityId, $locale)
    {
        return self::query()
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->where('locale', $locale)
            ->where('is_active', true)
            ->where('question', '<>', '')
            ->where('answer', '<>', '')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();
    }

    /**
     * Replace all FAQ records for the active admin languages.
     *
     * Incomplete pairs are intentionally ignored: FAQ is optional, but a
     * record is only valid when both question and answer are present.
     *
     * @param string $entityType
     * @param int $entityId
     * @param array $faqByLocale
     * @return void
     */
    public static function syncForEntity($entityType, $entityId, $faqByLocale)
    {
        $allowedLocales = [];
        foreach (Language::getLanguages() as $language) {
            $allowedLocales[] = $language->short;
        }

        foreach ($allowedLocales as $locale) {
            self::query()
                ->where('entity_type', $entityType)
                ->where('entity_id', $entityId)
                ->where('locale', $locale)
                ->delete();

            $items = isset($faqByLocale[$locale]) && is_array($faqByLocale[$locale])
                ? $faqByLocale[$locale]
                : [];
            $questions = isset($items['question']) && is_array($items['question'])
                ? $items['question']
                : [];
            $answers = isset($items['answer']) && is_array($items['answer'])
                ? $items['answer']
                : [];
            $active = isset($items['is_active']) && is_array($items['is_active'])
                ? $items['is_active']
                : [];

            // The browser reindexes rows after sorting, but using the actual
            // submitted keys also makes the server-side order deterministic
            // for manually crafted requests.
            $pairIndexes = array_values(array_unique(array_merge(
                array_keys($questions),
                array_keys($answers),
                array_keys($active)
            )));
            $sortOrder = 0;
            foreach ($pairIndexes as $index) {
                $question = trim(strip_tags((string) ($questions[$index] ?? '')));
                $answer = self::sanitizeAnswer((string) ($answers[$index] ?? ''));

                // Empty or half-filled rows are not persisted.
                if ($question === '' || trim(strip_tags($answer)) === '') {
                    continue;
                }

                $questionLength = function_exists('mb_strlen')
                    ? mb_strlen($question, 'UTF-8')
                    : strlen($question);
                if ($questionLength > self::MAX_QUESTION_LENGTH) {
                    throw ValidationException::withMessages([
                        'faq' => 'Вопрос FAQ не может содержать более ' . self::MAX_QUESTION_LENGTH . ' символов.',
                    ]);
                }

                self::query()->create([
                    'entity_type' => $entityType,
                    'entity_id' => $entityId,
                    'locale' => $locale,
                    'question' => $question,
                    'answer' => $answer,
                    'sort_order' => $sortOrder++,
                    'is_active' => !isset($active[$index]) || (string) $active[$index] !== '0',
                ]);
            }
        }
    }

    /**
     * Remove FAQ records when their product or brand is deleted.
     *
     * @param string $entityType
     * @param int $entityId
     * @return int
     */
    public static function deleteForEntity($entityType, $entityId)
    {
        return self::query()
            ->where('entity_type', $entityType)
            ->where('entity_id', $entityId)
            ->delete();
    }

    /**
     * Keep only the small set of markup supported by the FAQ editor.
     *
     * @param string $html
     * @return string
     */
    public static function sanitizeAnswer($html)
    {
        $html = trim($html);
        if ($html === '') {
            return '';
        }

        // DOMDocument removes dangerous attributes and javascript URLs more
        // reliably than strip_tags alone. The fallback keeps the application
        // usable on installations without the DOM extension.
        if (class_exists('DOMDocument')) {
            $document = new DOMDocument('1.0', 'UTF-8');
            libxml_use_internal_errors(true);
            $document->loadHTML(
                '<?xml encoding="UTF-8"><div id="faq-root">' . $html . '</div>',
                LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
            );
            libxml_clear_errors();

            $root = $document->getElementById('faq-root');
            if ($root) {
                self::sanitizeNode($root, $document);
                $result = '';
                foreach ($root->childNodes as $child) {
                    $result .= $document->saveHTML($child);
                }

                return trim($result);
            }
        }

        $html = strip_tags($html, '<p><br><ul><ol><li><a><strong><b><em><i><u><s><del><blockquote><code><pre>');
        $html = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s+style\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace_callback('/\s+href\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', function ($match) {
            $value = trim($match[1], "\\\"'");
            return preg_match('/^(https?:\/\/|mailto:|\/|#)/i', $value) ? ' href="' . e($value) . '"' : '';
        }, $html);

        return trim($html);
    }

    /**
     * @param \DOMNode $node
     * @param DOMDocument $document
     * @return void
     */
    protected static function sanitizeNode($node, DOMDocument $document)
    {
        $allowedTags = ['div', 'p', 'br', 'ul', 'ol', 'li', 'a', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'blockquote', 'code', 'pre'];
        $allowedAttributes = ['href', 'title'];

        for ($index = $node->childNodes->length - 1; $index >= 0; $index--) {
            $child = $node->childNodes->item($index);
            if ($child->nodeType !== XML_ELEMENT_NODE) {
                continue;
            }

            $tag = strtolower($child->nodeName);
            if (!in_array($tag, $allowedTags, true)) {
                while ($child->firstChild) {
                    $node->insertBefore($child->firstChild, $child);
                }
                $node->removeChild($child);
                continue;
            }

            if ($child->hasAttributes()) {
                for ($attributeIndex = $child->attributes->length - 1; $attributeIndex >= 0; $attributeIndex--) {
                    $attribute = $child->attributes->item($attributeIndex);
                    if (!in_array(strtolower($attribute->name), $allowedAttributes, true)) {
                        $child->removeAttributeNode($attribute);
                    }
                }
            }

            if ($tag === 'a' && $child->hasAttribute('href')) {
                $href = trim($child->getAttribute('href'));
                if (!preg_match('/^(https?:\/\/|mailto:|\/|#)/i', $href)) {
                    $child->removeAttribute('href');
                }
            }

            self::sanitizeNode($child, $document);
        }
    }
}
