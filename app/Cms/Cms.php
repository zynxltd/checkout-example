<?php

namespace App\Cms;

use Closure;
use Illuminate\Contracts\Filesystem\Filesystem;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

/**
 * Saved CMS content. Each thing that can be edited is one JSON document with a key: "home", "menu", "product/600610"...
 * Only edits are stored. Anything never edited comes from the defaults in code, so "Reset" is simply deleting the document.
 */
class Cms
{
    /** @var array<string, mixed> */
    private array $memo = [];

    public static function make(): self
    {
        return app(self::class);
    }

    public static function disk(): Filesystem
    {
        return Storage::disk(config('cms.disk'));
    }

    /** @return array<string, mixed>|null */
    public function get(string $key): ?array
    {
        return $this->remember('doc:'.$key, fn () => $this->read(self::path($key)));
    }

    /** The saved document, or the default when it has never been edited. @return array<string, mixed> */
    public function doc(string $key, Closure $default): array
    {
        return $this->get($key) ?? $this->remember('default:'.$key, $default);
    }

    /** @param  array<string, mixed>  $data */
    public function put(string $key, array $data): void
    {
        $this->backup($key);
        $this->write(self::path($key), json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR));
        $this->memo = [];
    }

    /** Show a draft for the rest of this request only. Nothing is saved. @param array<string, mixed> $data */
    public function showDraft(string $key, array $data): void
    {
        $this->memo = ['doc:'.$key => $data];
        if (str_contains($key, '/')) {
            [$type, $id] = explode('/', $key, 2);
            $ids = $this->ids($type);
            $this->memo['ids:'.$type] = array_values(array_unique([...$ids, $id]));
        }
    }

    /** The last things saved, newest first. @return list<array{key: string, time: int}> */
    public function recent(int $max): array
    {
        $found = [];
        foreach (self::disk()->getDriver()->listContents('content', true) as $file) {
            if ($file->isFile() && str_ends_with($file->path(), '.json')) {
                $found[] = ['key' => str_replace('~', '/', substr($file->path(), 8, -5)), 'time' => (int) $file->lastModified()];
            }
        }
        usort($found, static fn (array $a, array $b): int => $b['time'] <=> $a['time']);

        return array_slice($found, 0, $max);
    }

    public function forget(string $key): void
    {
        $this->backup($key);
        self::disk()->delete(self::path($key));
        $this->memo = [];
    }

    public function hasPrevious(string $key): bool
    {
        return self::disk()->exists(self::path($key, 'previous'));
    }

    /** Swap the saved document with the version before it, so undoing twice redoes. */
    public function undo(string $key): bool
    {
        $previous = self::disk()->get(self::path($key, 'previous'));
        if ($previous === null) {
            return false;
        }
        $this->backup($key);
        if ($previous === '') {
            self::disk()->delete(self::path($key));
        } else {
            $this->write(self::path($key), $previous);
        }
        $this->memo = [];

        return true;
    }

    /** Ids of the saved documents of one type: ids('product') => ["600610", ...]. @return list<string> */
    public function ids(string $type): array
    {
        return $this->remember('ids:'.$type, fn () => array_values(array_map(
            static fn (string $file): string => str_replace('~', '/', basename($file, '.json')),
            array_filter(self::disk()->files('content/'.$type), static fn (string $file): bool => str_ends_with($file, '.json')),
        )));
    }

    /** Worked out once per request; saving anything clears it. */
    public function remember(string $name, Closure $make): mixed
    {
        if (! array_key_exists($name, $this->memo)) {
            $this->memo[$name] = $make();
        }

        return $this->memo[$name];
    }

    private function backup(string $key): void
    {
        $this->write(self::path($key, 'previous'), self::disk()->get(self::path($key)) ?? '');
    }

    /** @return array<string, mixed>|null */
    private function read(string $path): ?array
    {
        $json = self::disk()->get($path);
        if ($json === null) {
            return null;
        }
        $data = json_decode($json, true);
        if (! is_array($data)) {
            report(new RuntimeException("CMS document {$path} is not readable, showing the default instead."));

            return null;
        }

        return $data;
    }

    private function write(string $path, string $contents): void
    {
        if (! self::disk()->put($path, $contents)) {
            throw new RuntimeException('The CMS could not save to its storage.');
        }
    }

    private static function path(string $key, string $folder = 'content'): string
    {
        if (! preg_match('~^[a-z][a-z0-9-]*(/[A-Za-z0-9][A-Za-z0-9/_-]*)?$~', $key)) {
            throw new RuntimeException('Invalid CMS key.');
        }
        [$type, $id] = array_pad(explode('/', $key, 2), 2, null);

        return $folder.'/'.$type.($id === null ? '' : '/'.str_replace('/', '~', $id)).'.json';
    }
}
