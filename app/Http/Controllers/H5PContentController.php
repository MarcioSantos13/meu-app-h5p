<?php

namespace App\Http\Controllers;

use Aditya\LaravelH5P\Eloquents\H5pContent;
use Aditya\LaravelH5P\Eloquents\H5pLibrary;
use App\Http\Requests\StoreH5PContentRequest;
use App\Repositories\H5PContentRepository;
use Illuminate\Support\Facades\App;

class H5PContentController extends Controller
{
    public function __construct(
        private readonly H5PContentRepository $repository
    ) {}

    public function index()
    {
        $contents = $this->repository->getByUser(
            auth()->id(),
            15,
            request('search'),
            request('status')
        );

        return view('h5p.index', compact('contents'));
    }

    public function create()
    {
        $h5p = App::make('LaravelH5p');
        $editor = $h5p::get_editor();

        return view('h5p.create', compact('editor'));
    }

    public function store(StoreH5PContentRequest $request)
    {
        $h5p = App::make('LaravelH5p');
        $core = $h5p::$core;
        $editor = $h5p::$h5peditor;

        $content = [
            'disable' => 0,
            'user_id' => auth()->id(),
            'title' => $request->get('title'),
            'embed_type' => 'div',
            'filtered' => '',
            'slug' => config('laravel-h5p.slug'),
        ];

        try {
            $content['library'] = $core->libraryFromString($request->get('library'));
            if (! $content['library']) {
                return back()->with('error', 'Biblioteca inválida. Verifique se o editor H5P carregou corretamente e selecione um tipo de conteúdo.');
            }

            $content['library']['libraryId'] = $core->h5pF->getLibraryId(
                $content['library']['machineName'],
                $content['library']['majorVersion'],
                $content['library']['minorVersion']
            );

            if (! $content['library']['libraryId']) {
                return back()->with('error', 'Biblioteca não encontrada.');
            }

            $params = json_decode($request->get('parameters'));
            if ($params === null) {
                return back()->with('error', 'Parâmetros inválidos.');
            }

            $content['params'] = json_encode($params->params);

            $content['id'] = $core->saveContent($content);

            $oldLibrary = null;
            $oldParams = null;
            $editor->processParameters($content['id'], $content['library'], $params, $oldLibrary, $oldParams);

            H5pContent::where('id', $content['id'])->update(['published' => true]);

            return redirect()
                ->route('h5p.view', $content['id'])
                ->with('success', 'Conteúdo criado com sucesso!');
        } catch (\Exception $e) {
            return redirect()
                ->route('h5p.create')
                ->with('error', 'Erro ao criar conteúdo: '.$e->getMessage());
        }
    }

    public function show($id)
    {
        $content = $this->repository->findByUserOrFail($id, auth()->id());
        $library = H5pLibrary::find($content->library_id);

        abort_if(! $library, 404, 'Biblioteca não encontrada.');

        $h5p = App::make('LaravelH5p');
        $coreContent = $h5p->get_content($id);
        $settings = $h5p::get_editor();
        $embed = $h5p->get_embed($coreContent, $settings);

        return view('h5p.show', compact('content', 'library', 'embed'));
    }

    public function edit($id)
    {
        $content = $this->repository->findByUserOrFail($id, auth()->id());

        $h5p = App::make('LaravelH5p');
        $coreContent = $h5p->get_content($id);
        $editor = $h5p::get_editor($coreContent);

        return view('h5p.edit', compact('content', 'coreContent', 'editor'));
    }

    public function update(StoreH5PContentRequest $request, $id)
    {
        $existing = $this->repository->findByUserOrFail($id, auth()->id());

        $h5p = App::make('LaravelH5p');
        $core = $h5p::$core;
        $editor = $h5p::$h5peditor;

        $content = [
            'id' => $id,
            'disable' => 0,
            'user_id' => auth()->id(),
            'title' => $request->get('title'),
            'embed_type' => 'div',
            'filtered' => '',
            'slug' => config('laravel-h5p.slug'),
        ];

        try {
            $content['library'] = $core->libraryFromString($request->get('library'));
            if (! $content['library']) {
                return back()->with('error', 'Biblioteca inválida. Verifique se o editor H5P carregou corretamente e selecione um tipo de conteúdo.');
            }

            $content['library']['libraryId'] = $core->h5pF->getLibraryId(
                $content['library']['machineName'],
                $content['library']['majorVersion'],
                $content['library']['minorVersion']
            );

            if (! $content['library']['libraryId']) {
                return back()->with('error', 'Biblioteca não encontrada.');
            }

            $params = json_decode($request->get('parameters'));
            if ($params === null) {
                return back()->with('error', 'Parâmetros inválidos.');
            }

            $content['params'] = json_encode($params->params);

            $core->saveContent($content);

            $oldLibrary = $existing->library_id;
            $oldParams = $existing->parameters;
            $editor->processParameters($content['id'], $content['library'], $params, $oldLibrary, $oldParams);

            H5pContent::where('id', $content['id'])->update(['published' => true]);

            return redirect()
                ->route('h5p.view', $content['id'])
                ->with('success', 'Conteúdo atualizado com sucesso!');
        } catch (\Exception $e) {
            return redirect()
                ->route('h5p.edit', $id)
                ->with('error', 'Erro ao atualizar conteúdo: '.$e->getMessage());
        }
    }

    public function destroy($id)
    {
        $content = $this->repository->findByUserOrFail($id, auth()->id());
        $content->delete();

        return redirect()
            ->route('h5p.index')
            ->with('success', 'Conteúdo deletado com sucesso!');
    }
}
