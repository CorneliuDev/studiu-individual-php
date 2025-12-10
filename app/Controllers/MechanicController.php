<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\Controller;
use App\Models\Mechanic;
use App\Models\Car;

class MechanicController extends Controller{
    public function index(Request $request, Response $response){
        $mechanics = Mechanic::all();
        $response->getBody()->write($this->view('mechanics/index.view.php',['mechanics'=>$mechanics]));
        return $response;
    }

    public function create(Request $request, Response $response) {
    $cars = Car::all(); // trimitem toate mașinile
    $response->getBody()->write(
        $this->view('mechanics/create.view.php', ['cars' => $cars])
    );
    return $response;
}

public function store(Request $request, Response $response) {
    $data = $request->getParsedBody();

    // creăm mecanicul
    $mechanic = Mechanic::create(['name' => $data['name']]);

    // dacă s-a introdus o mașină, o creăm și o legăm de mecanic
    if (!empty($data['car_name'])) {
        Car::create([
            'name' => $data['car_name'],
            'mechanic_id' => $mechanic->id
        ]);
    }

    return $response->withHeader('Location', '/mechanics')->withStatus(302);
}


    public function edit(Request $request, Response $response, $args) {
        $mechanic = Mechanic::find($args['id']);
        $response->getBody()->write($this->view('mechanics/edit.view.php', ['mechanic' => $mechanic]));
        return $response;
    }

        public function update(Request $request, Response $response, $args) {
            $mechanic = Mechanic::findOrFail($args['id']);
            $data = $request->getParsedBody();

            // actualizăm numele
            $mechanic->update(['name' => $data['name']]);

            // dacă s-a introdus o mașină nouă, o creăm și o legăm de mecanic
            if (!empty($data['car_name'])) {
                Car::create([
                    'name' => $data['car_name'],
                    'mechanic_id' => $mechanic->id
                ]);
            }

            return $response->withHeader('Location', '/mechanics')->withStatus(302);
        }


            public function deleteConfirm(Request $request, Response $response, $args) {
            $mechanic = Mechanic::findOrFail($args['id']);
            $response->getBody()->write(
                $this->view('mechanics/delete.view.php', ['mechanic' => $mechanic])
            );
            return $response;
        }

        public function delete(Request $request, Response $response, $args) {
            $mechanic = Mechanic::findOrFail($args['id']);
            $mechanic->delete();

            return $response
                ->withHeader('Location', '/mechanics')
                ->withStatus(302);
        }
}