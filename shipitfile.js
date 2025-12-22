module.exports = function (shipit) {
  require("shipit-deploy")(shipit);

  shipit.initConfig({
    default: {
      workspace: "/tmp/workspace", // temporary clone
      deployTo: "/home/youruser/yourapp", // target path on server
      repositoryUrl: "https://github.com/Bunheng123/cloudinary.git",
      branch: "main",
      keepReleases: 3,
      ignores: [
        ".git",
        "node_modules",
        "Public/node_modules", // ignore nested frontend dependencies
        "Public/package-lock.json",
        "Public/package.json",
        "package-lock.json",
        "package.json",
        "readme.md",
        ".vscode",
      ],
    },
    production: {
      servers: "user@yourserver.com", // your server SSH
    },
  });

  // After code is updated on server
  shipit.on("updated", async () => {
    // Install PHP dependencies
    await shipit.remote(
      `cd ${shipit.config.deployTo}/current && composer install --no-dev`
    );

    // Optional: clear old cache / logs if you use them
    // await shipit.remote(`cd ${shipit.config.deployTo}/current && rm -rf storage/cache/*`);
  });

  // Optional: notify deployment finished
  shipit.on("deployed", () => {
    console.log("Deployment finished successfully!");
  });
};
