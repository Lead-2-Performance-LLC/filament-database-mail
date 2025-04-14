<?php

declare(strict_types=1);

namespace MartinPetricko\FilamentDatabaseMail;

use Illuminate\Support\Str;
use MartinPetricko\LaravelDatabaseMail\Events\Contracts\TriggersDatabaseMail;
use MartinPetricko\LaravelDatabaseMail\Facades\LaravelDatabaseMail;
use MartinPetricko\LaravelDatabaseMail\Properties\Property;

class FilamentDatabaseMail
{
    /**
     * @param class-string<TriggersDatabaseMail> $event
     *
     * @return array<string, mixed>
     */
    public function getEventMergeTags(string $event): array
    {
        $mergeTags = [];
        foreach (LaravelDatabaseMail::getEventAttributes($event) as $property) {
            $mergeTags[$property->getName()] = $this->transformProperty($property);
        }

        return $mergeTags;
    }

    /** @return array{name: string, value?: string, mergeTags?: array<mixed>, rules?: array<string, array{name: string, before: string, after: string}>} */
    protected function transformProperty(Property $property): array
    {
        /** @var array{name: string, rules: array<string, array{name: string, before: string, after: string}>} $mergeTag */
        $mergeTag = [
            'name' => Str::headline($property->getName()),
        ];

        if ($property->hasProperties()) {
            $mergeTags = [];
            foreach ($property->getProperties() as $subProperty) {
                $mergeTags[$subProperty->getName()] = $this->transformProperty($subProperty);
            }
            $mergeTag['mergeTags'] = $mergeTags;
        } else {
            $mergeTag['value'] = '{{ ' . $property->getAccessor() . ' }}';
        }

        if ($property->isNullable()) {
            $mergeTag['rules']['empty'] = [
                'name' => __('filament-database-mail::filament.merge_tags.rules.empty'),
                'before' => "@if(empty(" . $property->getAccessor() . "))\n",
                'after' => "@endif\n",
            ];
            $mergeTag['rules']['not_empty'] = [
                'name' => __('filament-database-mail::filament.merge_tags.rules.not_empty'),
                'before' => "@if(!empty(" . $property->getAccessor() . "))\n",
                'after' => "@endif\n",
            ];
        }

        if ($property->isBoolean()) {
            $mergeTag['rules']['true'] = [
                'name' => __('filament-database-mail::filament.merge_tags.rules.true'),
                'before' => "@if(" . $property->getAccessor() . " == true)\n",
                'after' => "@endif\n",
            ];
            $mergeTag['rules']['false'] = [
                'name' => __('filament-database-mail::filament.merge_tags.rules.false'),
                'before' => "@if(" . $property->getAccessor() . " == false)\n",
                'after' => "@endif\n",
            ];
        }

        if ($property->isTraversable()) {
            unset($mergeTag['value']);

            $mergeTag['rules']['each'] = [
                'name' => __('filament-database-mail::filament.merge_tags.rules.each'),
                'before' => "@foreach(" . $property->getAccessor() . " as $" . $property->getName() . "Item)\n",
                'after' => "@endforeach\n",
            ];

            if ($property->hasProperties()) {
                $mergeTags = [];
                foreach ($property->getProperties() as $subProperty) {
                    $mergeTags[] = [
                        'name' => Str::headline($subProperty->getName()),
                        'value' => '{{ $' . $property->getName() . 'Item' . $subProperty->getAccessor(false) . ' }}'
                    ];
                }
            } else {
                $mergeTags = [
                    [
                        'name' => Str::headline($property->getName() . ' item'),
                        'value' => '{{ $' . $property->getName() . 'Item }}'
                    ]
                ];
            }

            $mergeTag['mergeTags'] = $mergeTags;
        }

        return $mergeTag;
    }
}
