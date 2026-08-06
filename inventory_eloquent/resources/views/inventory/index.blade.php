{{--
Reflection:
{{--
Reflection:
This assignment went smoother than I expected. Compared to previous assignments,
it felt easier because I did not have to write as much database code. After the
database and migration were set up, Eloquent made inserting and displaying the
items straightforward. I liked how the model handled much of the database work
for me.
--}}
--}}

<!DOCTYPE html>
<html>
<head>
    <title>Inventory</title>
</head>
<body>

    <h1>Inventory Items</h1>

    <ul>
        @foreach($items as $item)
            <li>
                {{ $item->item_name }} ({{ $item->quantity }}) - {{ $item->category }}
            </li>
        @endforeach
    </ul>

</body>
</html>