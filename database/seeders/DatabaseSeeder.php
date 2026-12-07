<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\Text;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Роли
        $adminRole = Role::create(['name' => 'admin']);
        $journalistRole = Role::create(['name' => 'journalist']);
        $userRole = Role::create(['name' => 'user']);

        // Категории
        $tech = Category::create(['name' => 'Технологии']);
        $med = Category::create(['name' => 'Медицина']);
        $space = Category::create(['name' => 'Космос']);

        // Тестовые учётные записи (пароль хешируется автоматически)
        User::create(['login' => 'admin', 'password' => 'admin123', 'role_id' => $adminRole->id]);
        $journalist = User::create(['login' => 'journalist', 'password' => 'journalist123', 'role_id' => $journalistRole->id]);
        User::create(['login' => 'user', 'password' => 'user123', 'role_id' => $userRole->id]);

        // Демонстрационные статьи
        $articles = [
            [$tech, 'Нейросети научились писать код', 'Новые модели искусственного интеллекта способны самостоятельно создавать работающие программы по текстовому описанию. Разработчики отмечают, что это ускоряет рутинную работу, но проверка результата по-прежнему остаётся за человеком.'],
            [$tech, 'Квантовые компьютеры: шаг вперёд', 'Исследователи сообщили об увеличении времени стабильной работы кубитов. Это приближает момент, когда квантовые вычисления станут применимы для практических задач.'],
            [$med, 'Новый метод ранней диагностики', 'Учёные предложили анализ крови, который позволяет выявлять некоторые заболевания на самых ранних стадиях, когда лечение наиболее эффективно.'],
            [$med, 'Персонализированная медицина', 'Подбор лекарств по генетическому профилю пациента постепенно переходит из экспериментальных программ в обычные клиники.'],
            [$space, 'Новая миссия к Луне', 'Космические агентства объявили о подготовке очередной лунной миссии. Основная цель — изучение полярных регионов и поиск водяного льда.'],
            [$space, 'Телескоп обнаружил далёкую галактику', 'Астрономы зафиксировали свет галактики, существовавшей спустя всего несколько сотен миллионов лет после Большого взрыва.'],
        ];

        foreach ($articles as $i => [$category, $heading, $body]) {
            $text = Text::create([
                'heading' => $heading,
                'text' => $body,
                'category_id' => $category->id,
                'user_id' => $journalist->id,
            ]);
            // Чтобы сортировка «от новых к старым» была заметна
            $text->forceFill(['created_at' => now()->subHours(count($articles) - $i)])->save();
        }
    }
}
