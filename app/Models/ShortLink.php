<?php

    namespace App\Models;

    use Illuminate\Database\Eloquent\Model;
    use Illuminate\Database\Eloquent\Relations\BelongsTo;
    use Illuminate\Database\Eloquent\Relations\HasMany;
    use Illuminate\Database\Eloquent\SoftDeletes;
    use Illuminate\Support\Str;

    class ShortLink extends Model
    {
        use SoftDeletes;

        protected $fillable = [
            'user_id',
            'original_url',
            'code',
        ];

        protected $appends = [
            'short_url',
        ];

        protected static function booted(): void
        {
            static::creating(function (ShortLink $shortLink): void {
                if (blank($shortLink->code)) {
                    $shortLink->code = self::generateUniqueCode();
                }
            });
        }

        public static function generateUniqueCode(int $length = 8): string
        {
            /*
                Заранее отвечаю почему не Str::random(8):
                Он юзает и верхний и нижний регистр хотя результат будет тот же
                т.е
                A -> a
                a -> a

                и буквенные будут встречаться намного чаще и быстрее кончатся
            */

            $alphabet = '0123456789abcdefghijklmnopqrstuvwxyz';
            $code = '';

            do {
                $code = '';

                for ($i = 0; $i < $length; $i++) {
                    $code .= $alphabet[random_int(0, strlen($alphabet) - 1)];
                }
            } while (self::query()->where('code', $code)->exists());

            return $code;
        }

        public function getShortUrlAttribute(): string
        {
            return url('/' . $this->code);
        }

        public function user(): BelongsTo
        {
            return $this->belongsTo(User::class);
        }

        public function clicks(): HasMany
        {
            return $this->hasMany(LinkClick::class);
        }

    }
