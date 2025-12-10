<?php
namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Controllers\Controller;
use App\Models\Owner;
use App\Models\Car;

class OwnerController extends Controller {
    public function index(Request $request, Response $response) {
        $owners = Owner::all();
        $response->getBody()->write($this->view('owners/index.view.php', ['owners' => $owners]));
        return $response;
    }

   public function create(Request $request, Response $response) {
        // aducem TOATE mașinile din DB
        $cars = Car::all();

        $response->getBody()->write(
            $this->view('owners/create.view.php', ['cars' => $cars])
        );
        return $response;
    }

   public function store(Request $request, Response $response) {
    $data = $request->getParsedBody();

    // verificăm dacă există deja mașina cu acest nume
    $car = Car::firstOrCreate(['name' => $data['car_name']]);

    // creăm proprietarul
    $owner = new Owner();
    $owner->name = $data['name'];
    $owner->car_id = $car->id;
    $owner->save();

    return $response
        ->withHeader('Location', '/owners')
        ->withStatus(302);
}



   public function edit(Request $request, Response $response, $args) {
    // găsim proprietarul după ID
    $owner = Owner::findOrFail($args['id']);

    // aducem toate mașinile din DB pentru dropdown
    $cars = Car::all();

    // trimitem atât owner cât și cars către view
    $response->getBody()->write(
        $this->view('owners/edit.view.php', [
            'owner' => $owner,
            'cars'  => $cars
        ])
    );

    return $response;
}


    public function update(Request $request, Response $response, $args) {
        $owner = Owner::find($args['id']);
        $data = $request->getParsedBody();
        $owner->update($data);
        return $response->withHeader('Location', '/owners')->withStatus(302);
    }

    public function deleteConfirm(Request $request, Response $response, $args) {
    $owner = Owner::findOrFail($args['id']);
    $response->getBody()->write(
        $this->view('owners/delete.view.php', ['owner' => $owner])
    );
    return $response;
}

        public function delete(Request $request, Response $response, $args) {
            $owner = Owner::findOrFail($args['id']);
            $owner->delete();

            // redirect înapoi la lista proprietarilor
            return $response
                ->withHeader('Location', '/owners')
                ->withStatus(302);
        }

}
