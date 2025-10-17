<h1>welcome to my project</h1>

<table border="1">
    <thead>
        <tr>
            <th>
                Title
            </th>
            <th>
                Content
            </th>
            <th>
                image
            </th>
            <th>
                Author
            </th>
        </tr>
    </thead>
    <tbody>
        @forelse ($blogs as $blog)
            <tr>
                <td>
                    <center>
                        {{ $blog->title }}
                    </center>
                </td>
                <td>
                    <center>
                        {{ $blog->content }}
                    </center>
                </td>
                <td>
                    <center>
                        {{ $blog->image }}
                    </center>
                </td>
                <td>
                    <center>
                        {{ $blog?->author?->name }}
                    </center>
                </td>
            </tr>
        @empty
            <p>data kosong</p>
        @endforelse
    </tbody>
</table>



<a href="/blog">
    <button>halaman blog</button>
</a>
{{ $data }}
