<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use Illuminate\Http\Request;

class TagController extends Controller
{
    //タグを追加する
    public function store(StoreTagRequest $request)
    {

        Tag::create($request->validated());

        return redirect('/admin');
    }

    //タグの「編集」ボタンを押す
    public function edit(Tag $tag)
    {
        return view('admin.tags.edit', compact('tag'));
    }

    //タグ名を変更して「更新」ボタンを押す
    public function update(UpdateTagRequest $request, Tag $tag)
    {

        $tag->update($request->validated());

        return redirect('/admin');
    }

    //タグを削除する
    public function destroy(Tag $tag)
    {
        $tag->delete();

        return redirect('/admin');
    }
}
