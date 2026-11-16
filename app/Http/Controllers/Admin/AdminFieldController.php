<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventField;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminFieldController extends Controller
{
    /**
     * Show customizable registration fields for this event.
     */
    public function index(Event $event)
    {
        $fields = $event->fields()->orderBy('order_index')->get();

        return view('admin.fields.index', compact('event', 'fields'));
    }

    /**
     * Add a new dynamic registration field.
     */
    public function store(Request $request, Event $event)
    {
        $validated = $request->validate([
            'label' => ['required', 'string', 'max:100'],
            'field_name' => ['nullable', 'string', 'max:50'],
            'field_type' => ['required', 'in:text,number,select,textarea,email,tel'],
            'options' => ['nullable', 'string'],
            'is_required' => ['nullable', 'boolean'],
            'placeholder' => ['nullable', 'string', 'max:150'],
            'order_index' => ['nullable', 'integer'],
        ]);

        $fieldName = !empty($validated['field_name'])
            ? Str::snake($validated['field_name'])
            : Str::snake($validated['label']);

        // Check duplicate field name in same event
        if ($event->fields()->where('field_name', $fieldName)->exists()) {
            $fieldName .= '_' . rand(10, 99);
        }

        $maxOrder = $event->fields()->max('order_index') ?? 0;

        $event->fields()->create([
            'label' => $validated['label'],
            'field_name' => $fieldName,
            'field_type' => $validated['field_type'],
            'options' => $validated['options'] ?? null,
            'is_required' => $request->boolean('is_required', true),
            'placeholder' => $validated['placeholder'] ?? null,
            'order_index' => $validated['order_index'] ?? ($maxOrder + 1),
        ]);

        return redirect()->route('admin.events.fields.index', $event)
            ->with('success', "Kolom formulir '{$validated['label']}' berhasil ditambahkan ke pendaftaran!");
    }

    /**
     * Delete a dynamic registration field.
     */
    public function destroy(Event $event, EventField $field)
    {
        $label = $field->label;
        $field->delete();

        return redirect()->route('admin.events.fields.index', $event)
            ->with('success', "Kolom '{$label}' berhasil dihapus dari formulir.");
    }
}
