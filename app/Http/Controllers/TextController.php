<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Text;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TextController extends Controller
{
    private const RULES = [
        'heading' => 'required|string|max:255',
        'category_id' => 'required|exists:categories,id',
        'text' => 'required|string',
    ];

    private const MESSAGES = [
        'heading.required' => 'Введите заголовок.',
        'category_id.required' => 'Выберите категорию.',
        'category_id.exists' => 'Такой категории не существует.',
        'text.required' => 'Введите текст статьи.',
    ];

    // ---------- Главная ----------
    public function index()
    {
        $texts = Text::with(['category', 'user'])
            ->where('is_blocked', false)
            ->latest()
            ->paginate(10);

        return view('home', compact('texts'));
    }

    // ---------- Категория ----------
    public function category(Category $category)
    {
        $texts = $category->texts()
            ->with(['category', 'user'])
            ->where('is_blocked', false)
            ->latest()
            ->paginate(10);

        return view('category', compact('category', 'texts'));
    }

    // ---------- Журналист ----------
    public function create()
    {
        return view('journalist', [
            'categories' => Category::orderBy('name')->get(),
            'myTexts' => Text::where('user_id', Auth::id())->latest()->get(),
            'text' => null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate(self::RULES, self::MESSAGES);
        // Автор берётся из сессии, а не из формы
        $data['user_id'] = Auth::id();

        Text::create($data);

        return redirect()->route('journalist')->with('ok', 'Статья опубликована.');
    }

    public function edit(Text $text)
    {
        $this->authorizeText($text);

        return view('journalist', [
            'categories' => Category::orderBy('name')->get(),
            'myTexts' => Text::where('user_id', Auth::id())->latest()->get(),
            'text' => $text,
        ]);
    }

    public function update(Request $request, Text $text): RedirectResponse
    {
        $this->authorizeText($text);

        $text->update($request->validate(self::RULES, self::MESSAGES));

        $to = Auth::user()->hasRole('admin') && $text->user_id !== Auth::id() ? 'admin' : 'journalist';

        return redirect()->route($to)->with('ok', 'Статья обновлена.');
    }

    // Журналист редактирует только свои статьи, администратор — любые
    private function authorizeText(Text $text): void
    {
        abort_unless(
            $text->user_id === Auth::id() || Auth::user()->hasRole('admin'),
            403,
            'Вы можете редактировать только свои статьи.'
        );
    }
}
