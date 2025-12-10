<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\Controller;
use App\Models\Car;
use App\Models\Mechanic;

class CarController extends Controller{
    public function index(Request $request, Response $response){
        $cars = Car::all();
        $response->getBody()->write($this->view('cars/index.view.php',['cars'=>$cars]));
        return $response;
    }

    public function create(Request $request, Response $response) {
        $response->getBody()->write($this->view('cars/create.view.php'));
        return $response;
    }

    public function store(Request $request, Response $response) {
    $data = $request->getParsedBody();

    // dacă s-a introdus un mecanic, îl căutăm sau îl creăm
    $mechanicId = null;
    if (!empty($data['mechanic_name'])) {
        $mechanic = Mechanic::firstOrCreate(['name' => $data['mechanic_name']]);
        $mechanicId = $mechanic->id;
    }

    // creăm mașina
    Car::create([
        'name' => $data['name'],
        'mechanic_id' => $mechanicId
    ]);

    return $response->withHeader('Location', '/cars')->withStatus(302);
}

    public function edit(Request $request, Response $response, $args) {
        $car = Car::find($args['id']);
        $response->getBody()->write($this->view('cars/edit.view.php', ['car' => $car]));
        return $response;
    }

    public function update(Request $request, Response $response, $args) {
    $car = Car::findOrFail($args['id']);
    $data = $request->getParsedBody();

    $mechanicId = null;
    if (!empty($data['mechanic_name'])) {
        $mechanic = Mechanic::firstOrCreate(['name' => $data['mechanic_name']]);
        $mechanicId = $mechanic->id;
    }

        $car->update([
            'name' => $data['name'],
            'mechanic_id' => $mechanicId
        ]);

        return $response->withHeader('Location', '/cars')->withStatus(302);
    }


        public function deleteConfirm(Request $request, Response $response, $args) {
        $car = Car::findOrFail($args['id']);
        $response->getBody()->write(
            $this->view('cars/delete.view.php', ['car' => $car])
        );
        return $response;
    }

    public function destroy(Request $request, Response $response, $args) {
        $car = Car::findOrFail($args['id']);
        $car->delete();

        return $response->withHeader('Location', '/cars')->withStatus(302);
    }

}