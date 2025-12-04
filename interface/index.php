<?php 
    require __DIR__.'/App/Contracts/AuthProviderInterface.php';
    require __DIR__.'/App/Auth/InMemoryAuthProvider.php';
    require __DIR__.'/App/Service/AuthService.php';
    use App\Auth\InMemoryAuthProvider;
    use App\Services\AuthService;

    $provider = new InMemoryAuthProvider();
    $authService = new AuthService($provider); //connecting the implementor class which implements the interface to the class which consumes the interface.

    echo $authService->status() . "</br>";

    echo $authService->attemptLogin('alice',"password123");
    echo $authService->status()."</br>";

    $provider->logout();
    echo $authService->status(). "</br>";

?>