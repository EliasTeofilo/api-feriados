<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cidade;
use App\Models\Feriado;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ApiController extends Controller
{
    public function getFeriado(int $ibge, string $data)
    {
        try {
        
            $validator = Validator::make([
                'cod_ibge' => $ibge,
                'data' => $data
            ], [
                'cod_ibge' => 'required|integer',
                'data' => 'required|date_format:Y-m-d'
            ]);

            if($validator->fails()){
                throw new \Exception(implode(', ', $validator->errors()->all()), 422);
            }

            $feriado = DB::table('feriados')
                ->join('cidades', 'cidades.id', '=', 'feriados.cidade_id')
                ->where('cidades.cod_ibge', $ibge)
                ->where('feriados.data', $data)
                ->select('cidades.cidade', 'feriados.data', 'feriados.descricao')
                ->first();

            if(!$feriado){
                return response()->json(['message' => 'Não foram encontrados feriados para a cidade informada.'], 404);
            }

            return response()->json($feriado, 200);

        } catch (\Exception $e) {
            report($e);
            return response()->json(['message' => 'Erro ao buscar feriados: ' . $e->getMessage()], 404);
        }
    }

    public function sendFeriado(Request $request, int $ibge, string $data)
    {
        try {

            $validator = Validator::make([
                'cod_ibge' => $ibge,
                'data' => $data,
                'descricao' => $request->input('descricao')
            ], [
                'descricao' => 'required|string|max:255',
                'cod_ibge' => 'required|integer',
                'data' => 'required|date_format:Y-m-d'
            ]);

            if ($validator->fails()) {
                throw new \Exception(implode(', ', $validator->errors()->all()), 422);
            }

            DB::beginTransaction();
            $cidade = Cidade::where('cod_ibge', $ibge)->first();

            $feriado = Feriado::where('data', $data);

            if($feriado->exists()) {
                $registro = $feriado->where('cidade_id', $cidade->id)->first();
                return response()->json(['message' => 'Já existe feriado neste dia', 'feriado' => $registro], 201);
            }

            if (!$cidade) {
                return response()->json(['message' => 'Cidade não encontrada.'], 404);
            }

            $insert = Feriado::create([
                'cidade_id' => $cidade->id,
                'data' => $data,
                'descricao' => $request->input('descricao'),
            ]);
            $insert->save();
            DB::commit();

            return response()->json($insert, 201);

        } catch(\Exception $e){
            report($e);
            DB::rollBack();
            return response()->json(['message' => 'Erro ao cadastrar feriado: ' . $e->getMessage()], 500);
        }
    }

    public function sendNacional(Request $request)
    {
        try {

            $validator = Validator::make($request->all(), [
                'data' => 'required|date_format:Y-m-d',
                'descricao' => 'required|string|max:255'
            ]);
            
            if ($validator->fails()) {
                throw new \Exception(implode(', ', $validator->errors()->all()), 422);
            }
            $registro = Feriado::where('data', $request->input('data'))
                ->whereNull('cidade_id')
                ->first();

            if($registro) {
                return response()->json(['message' => 'Já existe feriado nacional neste dia', 'feriado' => $registro], 201);
            }

            DB::beginTransaction();
            $dados = Feriado::create([
                'cidade_id' => null,
                'data' => $request->input('data'),
                'descricao' => $request->input('descricao'),
                'nacional' => true
            ]);
            $dados->save();
            DB::commit();
            
            return response()->json($dados, 201);

        } catch (\Exception $e) {
            report($e);
            DB::rollBack();
            return response()->json(['message' => 'Erro ao cadastrar o feriado nacional: ' .$e->getMessage()], 500);
        }
    }

    public function deleteFeriado(int $id)
    {
        try {

            $registro = Feriado::find($id);
            if (!$registro) {
                return response()->json(['message' => 'Feriado não encontrado.'], 404);
            }

            DB::beginTransaction();
            $registro->delete();
            DB::commit();
            
            return response()->json(['message' => 'Feriado deletado com sucesso.'], 200);

        } catch (\Exception $e) {
            report($e);
            DB::rollBack();
            return response()->json(['message' => 'Erro ao deletar feriado: ' . $e->getMessage()], 500);
        }
    }
    
}
