module.exports = function (shipit) {
  require("shipit-deploy")(shipit);

  shipit.initConfig({
    default: {
      workspace: "/tmp/workspace", // temporary clone
      deployTo: "/home/youruser/yourapp", // target path on server
      repositoryUrl: "https://github.com/Bunheng123/cloudinary.git",
      branch: "main", // or your branch
      keepReleases: 3,
      ignores: [".git", "node_modules"],
    },
    production: {
      servers: "user@yourserver.com", // your server SSH
    },
  });

  shipit.on("updated", async () => {
    // Run composer install if needed
    await shipit.remote(
      `cd ${shipit.config.deployTo}/current && composer install --no-dev`
    );
  });
};
