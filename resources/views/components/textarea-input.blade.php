<div>
    <textarea
    id="{{ $id }}"
    name="{{ $name }}"
    rows="{{ $rows }}"
    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm {{ $class }}"
    placeholder="{{ $placeholder }}"
    >{{ old($name, $slot) }}</textarea>
</div>